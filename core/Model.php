<?php
declare(strict_types=1);

/**
 * Modelo genérico de una tabla de Supabase.
 * Su comportamiento se describe con una "definición": campos, columnas, búsquedas.
 */
class Model
{
    public function __construct(
        protected string $tabla,
        protected array $definicion
    ) {
    }

    public function tabla(): string
    {
        return $this->tabla;
    }

    public function definicion(): array
    {
        return $this->definicion;
    }

    public function campos(): array
    {
        return $this->definicion['campos'] ?? [];
    }

    /** Los identificadores sólo pueden contener letras, números y guiones (sirve para bigint y uuid). */
    public static function idValido(string $id): bool
    {
        return (bool)preg_match('/^[A-Za-z0-9-]{1,64}$/', $id);
    }

    /** Elimina caracteres con significado especial en los filtros de PostgREST. */
    public static function limpiarBusqueda(string $texto): string
    {
        $limpio = preg_replace('/[^\p{L}\p{N}\s._-]/u', '', $texto) ?? '';

        return mb_substr(trim($limpio), 0, 60);
    }

    // ---------------------------------------------------------------- Lectura

    public function listar(string $busqueda = ''): array
    {
        $filtros = 'select=*&order=id.desc&limit=1000';
        $busqueda = self::limpiarBusqueda($busqueda);
        $buscables = $this->definicion['buscables'] ?? [];

        if ($busqueda !== '' && $buscables) {
            $condiciones = [];

            foreach ($buscables as $columna) {
                $condiciones[] = $columna . '.ilike.*' . $busqueda . '*';
            }

            $filtros .= '&or=' . rawurlencode('(' . implode(',', $condiciones) . ')');
        }

        return Supabase::consultar($this->tabla, 'GET', [], $filtros);
    }

    /** Resultado estándar; el registro queda en $resultado['datos'][0]. */
    public function obtener(string $id): array
    {
        if (!self::idValido($id)) {
            return ['error' => true, 'mensaje' => 'Identificador no válido.', 'datos' => []];
        }

        return Supabase::consultar(
            $this->tabla,
            'GET',
            [],
            'select=*&limit=1&id=eq.' . rawurlencode($id)
        );
    }

    // ------------------------------------------------------------- Escritura

    public function crear(array $datos): array
    {
        foreach ($this->campos() as $nombre => $campo) {
            if (($campo['auto'] ?? '') === 'version') {
                $datos[$nombre] = '1.0';
            }
        }

        return Supabase::consultar($this->tabla, 'POST', $datos);
    }

    public function actualizar(string $id, array $datos): array
    {
        if (!self::idValido($id)) {
            return ['error' => true, 'mensaje' => 'Identificador no válido.', 'datos' => []];
        }

        foreach ($this->campos() as $nombre => $campo) {
            if (($campo['auto'] ?? '') === 'version') {
                $actual = $this->obtener($id);
                $datos[$nombre] = self::siguienteVersion((string)($actual['datos'][0][$nombre] ?? '1.0'));
            }
        }

        return Supabase::consultar($this->tabla, 'PATCH', $datos, 'id=eq.' . rawurlencode($id));
    }

    public function eliminar(string $id): array
    {
        if (!self::idValido($id)) {
            return ['error' => true, 'mensaje' => 'Identificador no válido.', 'datos' => []];
        }

        return Supabase::consultar($this->tabla, 'DELETE', [], 'id=eq.' . rawurlencode($id));
    }

    /** Comprueba los límites min / max de un campo numérico. */
    private static function enRango(float $valor, array $campo, string $etiqueta, array &$errores): bool
    {
        if (isset($campo['min']) && $valor < $campo['min']) {
            $errores[] = "«{$etiqueta}» no puede ser menor que {$campo['min']}.";
            return false;
        }

        if (isset($campo['max']) && $valor > $campo['max']) {
            $errores[] = "«{$etiqueta}» no puede ser mayor que {$campo['max']}.";
            return false;
        }

        return true;
    }

    /** "1.0" → "1.1", "2.9" → "2.10". */
    private static function siguienteVersion(string $actual): string
    {
        $partes = explode('.', $actual);
        $mayor = ctype_digit($partes[0] ?? '') ? (int)$partes[0] : 1;
        $menor = ctype_digit($partes[1] ?? '') ? (int)$partes[1] : 0;

        return $mayor . '.' . ($menor + 1);
    }

    // ------------------------------------------------------------ Validación

    /**
     * Valida y normaliza lo recibido del formulario.
     *
     * @return array{0: array, 1: array} [datos limpios, lista de errores]
     */
    public function validar(array $entrada): array
    {
        $datos = [];
        $errores = [];

        foreach ($this->campos() as $nombre => $campo) {
            if (!empty($campo['auto'])) {
                continue;
            }

            $etiqueta = (string)$campo['label'];
            $crudo = $entrada[$nombre] ?? '';
            $valor = is_string($crudo) ? trim($crudo) : '';

            if ($valor === '') {
                if (!empty($campo['requerido'])) {
                    $errores[] = "El campo «{$etiqueta}» es obligatorio.";
                } else {
                    $datos[$nombre] = null; // opcional vacío: permite borrar el dato
                }
                continue;
            }

            switch ($campo['tipo']) {
                case 'text':
                    $maximo = (int)($campo['max'] ?? 255);

                    if (mb_strlen($valor) > $maximo) {
                        $errores[] = "«{$etiqueta}» admite como máximo {$maximo} caracteres.";
                    } else {
                        $datos[$nombre] = $valor;
                    }
                    break;

                case 'number':
                    $numero = filter_var($valor, FILTER_VALIDATE_INT);

                    if ($numero === false) {
                        $errores[] = "«{$etiqueta}» debe ser un número entero.";
                    } elseif (self::enRango((float)$numero, $campo, $etiqueta, $errores)) {
                        $datos[$nombre] = $numero;
                    }
                    break;

                case 'decimal':
                    $normal = str_replace(',', '.', $valor);

                    if (!is_numeric($normal)) {
                        $errores[] = "«{$etiqueta}» debe ser un número (ej.: 125.50).";
                    } else {
                        $decimal = round((float)$normal, (int)($campo['dec'] ?? 2));

                        if (self::enRango($decimal, $campo, $etiqueta, $errores)) {
                            $datos[$nombre] = $decimal;
                        }
                    }
                    break;

                case 'date':
                    $partes = explode('-', $valor);
                    $esFecha = count($partes) === 3
                        && ctype_digit(implode('', $partes))
                        && checkdate((int)$partes[1], (int)$partes[2], (int)$partes[0]);

                    if ($esFecha) {
                        $datos[$nombre] = $valor;
                    } else {
                        $errores[] = "«{$etiqueta}» no es una fecha válida.";
                    }
                    break;

                case 'select':
                    $encontrada = false;

                    foreach ($campo['opciones'] as $clave => $texto) {
                        if ((string)$clave === $valor) {
                            $datos[$nombre] = $clave;
                            $encontrada = true;
                            break;
                        }
                    }

                    if (!$encontrada) {
                        $errores[] = "El valor de «{$etiqueta}» no es válido.";
                    }
                    break;

                case 'ref':
                    if (!self::idValido($valor)) {
                        $errores[] = "Selecciona un valor válido en «{$etiqueta}».";
                    } else {
                        $datos[$nombre] = ctype_digit($valor) ? (int)$valor : $valor;
                    }
                    break;
            }
        }

        return [$datos, $errores];
    }
}
