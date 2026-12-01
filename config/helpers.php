<?php
declare(strict_types=1);

/** Escapa texto para HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Construye una URL interna del front controller: enlace(['ruta' => 'modulo', 'n' => 1]). */
function enlace(array $parametros = []): string
{
    return 'index.php' . ($parametros ? '?' . http_build_query($parametros) : '');
}

/** Metadatos de los 20 módulos (config/modulos.php). */
function modulos_config(): array
{
    static $modulos = null;

    return $modulos ??= require BASE_PATH . '/config/modulos.php';
}

/** Nombres de los 10 reportes PDF (config/reportes.php). */
function reportes_config(): array
{
    static $reportes = null;

    return $reportes ??= require BASE_PATH . '/config/reportes.php';
}

/** "2026-11-17T10:30:00+00:00" → "2026-11-17 10:30". */
function fecha_corta(string $valor): string
{
    return $valor === '' ? '' : substr(str_replace('T', ' ', $valor), 0, 16);
}

/**
 * Devuelve el HTML de una celda de la tabla CRUD según el tipo de campo.
 *
 * @param array $definicion  Definición de la entidad (campos, columnas...).
 * @param array $opcionesRef Opciones de los campos tipo "ref" por nombre de campo.
 */
function celda(string $columna, array $registro, array $definicion, array $opcionesRef): string
{
    $valor = $registro[$columna] ?? '';
    $campo = $definicion['campos'][$columna] ?? null;

    if ($campo === null) {
        return $columna === 'created_at'
            ? e(fecha_corta((string)$valor))
            : e($valor);
    }

    switch ($campo['tipo']) {
        case 'select':
            $clave = (string)$valor;
            $texto = $campo['opciones'][$clave] ?? $clave;

            if (!empty($campo['badge'])) {
                if (in_array($clave, ['1', 'activo'], true)) {
                    $clase = 'activo';
                } elseif ($clave === 'pendiente') {
                    $clase = 'pendiente';
                } else {
                    $clase = 'inactivo';
                }
            } else {
                $clase = $campo['colores'][$clave] ?? '';
            }

            return $clase === ''
                ? e($texto)
                : '<span class="crud-estado crud-' . $clase . '">' . e($texto) . '</span>';

        case 'decimal':
            return $valor === '' || $valor === null
                ? ''
                : e(number_format((float)$valor, (int)($campo['dec'] ?? 2), '.', ','));

        case 'ref':
            return e($opcionesRef[$columna][(string)$valor] ?? ('#' . $valor));

        case 'date':
            return e(substr((string)$valor, 0, 10));

        default:
            return e($valor);
    }
}
