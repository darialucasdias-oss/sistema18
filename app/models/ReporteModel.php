<?php
declare(strict_types=1);

/** Consulta las tablas base y asignaciones declaradas para cada reporte. */
final class ReporteModel
{
    private const TABLA_LOG = 'tbl_18_m17_pdf_log';

    public function __construct(private int $numero)
    {
    }

    /** Carga las fuentes de datos y su definición de columnas para el reporte. */
    public function datos(): array
    {
        $definicionReporte = reportes_config()[$this->numero];
        $fuentes = [];
        $errores = [];

        foreach ($definicionReporte['modulos'] as $numeroModulo) {
            $claseModelo = sprintf('Modulo%02dModel', $numeroModulo);
            $definicion = (new $claseModelo())->pestanas()['base'];
            $registros = Supabase::consultar(
                "tbl_18_m{$numeroModulo}_base",
                'GET',
                [],
                'select=*&order=id.asc&limit=2000'
            );
            $asignaciones = Supabase::consultar(
                "rel_18_m{$numeroModulo}_entidad",
                'GET',
                [],
                'select=id,usuario_id,fecha_asignacion,estado&order=id.asc&limit=2000'
            );

            foreach (['registros' => $registros, 'asignaciones' => $asignaciones] as $tipo => $respuesta) {
                if ($respuesta['error']) {
                    $errores[] = 'Módulo ' . $numeroModulo . ' (' . $tipo . '): ' . $respuesta['mensaje'];
                }
            }

            $fuentes[] = [
                'numero' => $numeroModulo,
                'nombre' => modulos_config()[$numeroModulo]['nombre'],
                'tabla_base' => "tbl_18_m{$numeroModulo}_base",
                'tabla_rel' => "rel_18_m{$numeroModulo}_entidad",
                'definicion' => $definicion,
                'columnas' => array_values(array_diff($definicion['columnas'], ['id', 'created_at'])),
                'registros' => $registros['datos'],
                'asignaciones' => $asignaciones['datos'],
            ];
        }

        return ['fuentes' => $fuentes, 'errores' => $errores];
    }

    /** Emisiones anteriores de este reporte (la más reciente primero). */
    public function emisiones(): array
    {
        return Supabase::consultar(
            self::TABLA_LOG,
            'GET',
            [],
            'select=*&order=id.desc&limit=20&modulo_numero=eq.' . $this->numero
        );
    }

    /** Huella SHA-256 de todas las fuentes que componen el reporte. */
    public function hashContenido(array $fuentes): string
    {
        $contenido = array_map(static fn(array $fuente): array => [
            'modulo' => $fuente['numero'],
            'registros' => $fuente['registros'],
            'asignaciones' => $fuente['asignaciones'],
        ], $fuentes);

        return hash('sha256', (string)json_encode(
            ['reporte' => $this->numero, 'fuentes' => $contenido],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ));
    }

    public function registrarEmision(string $nombre, string $hash): array
    {
        return Supabase::consultar(self::TABLA_LOG, 'POST', [
            'modulo_numero'  => $this->numero,
            'nombre_reporte' => $nombre,
            'hash_sha256'    => $hash,
        ]);
    }
}
