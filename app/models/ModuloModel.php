<?php
declare(strict_types=1);

/**
 * Modelo base de un módulo. Cada módulo posee tres tablas (según la especificación):
 *
 *   base   → tbl_18_m{n}_base     (id, codigo, descripcion, estatus_id, created_at)
 *   config → tbl_18_m{n}_config   (id, parametro, valor, version)
 *   rel    → rel_18_m{n}_entidad  (id, m{n}_id, usuario_id, fecha_asignacion, estado)
 *
 * Las clases Modulo01Model … Modulo20Model sólo indican su número.
 */
abstract class ModuloModel
{
    protected int $numero;

    /** Título de la sección con los campos propios del módulo. */
    protected string $grupoExtra = 'Datos específicos';

    /** @var array<string, Model> */
    protected array $entidades = [];

    public function __construct()
    {
        foreach ($this->definiciones() as $clave => $definicion) {
            $this->entidades[$clave] = new Model($definicion['tabla'], $definicion);
        }
    }

    /** Campos propios del módulo (se agregan a tbl_18_m{n}_base). Lo define cada Modulo{NN}Model. */
    protected function camposExtra(): array
    {
        return [];
    }

    /** Columnas propias que se muestran en la tabla. */
    protected function columnasExtra(): array
    {
        return [];
    }

    /** Reglas de negocio propias del módulo: devuelve [datos, errores]. */
    protected function reglasBase(array $datos): array
    {
        return [$datos, []];
    }

    /** Valida con las reglas genéricas y, en la tabla base, con las reglas propias del módulo. */
    public function validar(string $clave, array $entrada): array
    {
        [$datos, $errores] = $this->entidad($clave)->validar($entrada);

        if ($clave === 'base' && !$errores) {
            [$datos, $errores] = $this->reglasBase($datos);
        }

        return [$datos, $errores];
    }

    public function numero(): int
    {
        return $this->numero;
    }

    public function entidad(string $clave): ?Model
    {
        return $this->entidades[$clave] ?? null;
    }

    /** Pestañas del módulo: clave => ['titulo', 'tabla', ...]. */
    public function pestanas(): array
    {
        $pestanas = [];

        foreach ($this->entidades as $clave => $modelo) {
            $pestanas[$clave] = $modelo->definicion();
        }

        return $pestanas;
    }

    /**
     * Opciones de un campo tipo "ref" (lista desplegable alimentada por otra tabla).
     *
     * @return array{opciones: array<string, string>, error: bool, mensaje: string}
     */
    public function opcionesRef(string $clave, string $campo): array
    {
        $definicion = $this->entidad($clave)?->campos()[$campo]['ref'] ?? null;

        if ($definicion === null) {
            return ['opciones' => [], 'error' => false, 'mensaje' => ''];
        }

        $columnas = array_merge(['id'], $definicion['etiquetas']);
        $respuesta = Supabase::consultar(
            $definicion['tabla'],
            'GET',
            [],
            'select=' . implode(',', $columnas) . '&order=id.asc&limit=1000'
        );

        $opciones = [];

        foreach ($respuesta['datos'] as $fila) {
            $partes = [];

            foreach ($definicion['etiquetas'] as $columna) {
                $partes[] = (string)($fila[$columna] ?? '');
            }

            $opciones[(string)$fila['id']] = implode(' — ', array_filter($partes, 'strlen'));
        }

        return [
            'opciones' => $opciones,
            'error'    => $respuesta['error'],
            'mensaje'  => $respuesta['mensaje'],
        ];
    }

    protected function definiciones(): array
    {
        $n = $this->numero;

        // Campos de la tabla base: comunes + propios del módulo
        $camposBase = [
            'codigo' => [
                'label' => 'Código', 'tipo' => 'text', 'requerido' => true,
                'max' => 60, 'placeholder' => "Ej.: M{$n}-0001", 'grupo' => 'Datos generales',
            ],
            'descripcion' => [
                'label' => 'Descripción', 'tipo' => 'text', 'requerido' => true,
                'max' => 255, 'placeholder' => 'Describe el registro', 'grupo' => 'Datos generales',
            ],
        ];
        $buscables = ['codigo', 'descripcion'];

        foreach ($this->camposExtra() as $nombre => $campo) {
            $campo['grupo'] = $this->grupoExtra;
            $camposBase[$nombre] = $campo;

            if ($campo['tipo'] === 'text' && empty($campo['auto'])) {
                $buscables[] = $nombre;
            }
        }

        $camposBase['estatus_id'] = [
            'label' => 'Estado', 'tipo' => 'select', 'requerido' => true, 'badge' => true,
            'default' => 1, 'opciones' => [1 => 'Activo', 2 => 'Inactivo'], 'grupo' => 'Datos generales',
        ];

        return [
            'base' => [
                'titulo'    => 'Registros base',
                'singular'  => 'registro',
                'icono'     => 'database',
                'tabla'     => "tbl_18_m{$n}_base",
                'buscables' => $buscables,
                'columnas'  => array_merge(['id', 'codigo', 'descripcion'], $this->columnasExtra(), ['estatus_id', 'created_at']),
                'campos'    => $camposBase,
            ],

            'config' => [
                'titulo'    => 'Configuración',
                'singular'  => 'parámetro',
                'icono'     => 'sliders-horizontal',
                'tabla'     => "tbl_18_m{$n}_config",
                'buscables' => ['parametro', 'valor'],
                'columnas'  => ['id', 'parametro', 'valor', 'version'],
                'campos'    => [
                    'parametro' => [
                        'label' => 'Parámetro', 'tipo' => 'text', 'requerido' => true,
                        'max' => 100, 'placeholder' => 'Ej.: LIMITE_DIARIO',
                    ],
                    'valor' => [
                        'label' => 'Valor', 'tipo' => 'text', 'requerido' => true,
                        'max' => 500, 'placeholder' => 'Valor del parámetro',
                    ],
                    // Versión tipo «1.0»: el número menor sube solo en cada actualización.
                    'version' => ['label' => 'Versión', 'tipo' => 'text', 'auto' => 'version'],
                ],
            ],

            'rel' => [
                'titulo'    => 'Asignaciones',
                'singular'  => 'asignación',
                'icono'     => 'link-2',
                'tabla'     => "rel_18_m{$n}_entidad",
                'buscables' => [],
                'columnas'  => ['id', "m{$n}_id", 'usuario_id', 'fecha_asignacion', 'estado'],
                'campos'    => [
                    "m{$n}_id" => [
                        'label' => 'Registro base', 'tipo' => 'ref', 'requerido' => true,
                        'ref' => ['tabla' => "tbl_18_m{$n}_base", 'etiquetas' => ['codigo', 'descripcion']],
                    ],
                    'usuario_id' => [
                        'label' => 'Usuario asignado', 'tipo' => 'ref', 'requerido' => true,
                        'ref' => ['tabla' => 'tbl_18_usuarios', 'etiquetas' => ['usuario', 'nombre']],
                    ],
                    'fecha_asignacion' => [
                        'label' => 'Fecha de asignación', 'tipo' => 'date', 'requerido' => true,
                        'default' => date('Y-m-d'),
                    ],
                    'estado' => [
                        'label' => 'Estado', 'tipo' => 'select', 'requerido' => true,
                        'default' => 'activo', 'badge' => true,
                        'opciones' => ['activo' => 'Activo', 'pendiente' => 'Pendiente', 'inactivo' => 'Inactivo'],
                    ],
                ],
            ],
        ];
    }
}
