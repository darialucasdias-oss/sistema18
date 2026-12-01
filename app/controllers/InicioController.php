<?php
declare(strict_types=1);

final class InicioController extends Controller
{
    public function inicio(): void
    {
        // Portada a pantalla completa, sin menú: el menú aparece al pulsar «Entrar».
        View::render('inicio/inicio', ['tituloPagina' => 'Bienvenido'], '');
    }

    /** Panel de control: totales por módulo (se guardan 2 min en sesión para no consultar 20 veces seguidas). */
    public function panel(): void
    {
        $cache = $_SESSION['panel_cache'] ?? null;

        if (isset($_GET['actualizar']) || !is_array($cache) || (time() - (int)($cache['hora'] ?? 0)) > 120) {
            $cache = $this->calcularPanel();

            if ($cache['error'] === '') {
                $_SESSION['panel_cache'] = $cache;
            }
        }

        View::render('inicio/panel', [
            'tituloPagina' => 'Panel de control',
            'menuActivo'   => 'panel',
            'panel'        => $cache,
            'reportes'     => reportes_config(),
        ]);
    }

    private function calcularPanel(): array
    {
        $filas = [];
        $error = '';

        foreach (modulos_config() as $numero => $meta) {
            $resultado = Supabase::consultar("tbl_18_m{$numero}_base", 'GET', [], 'select=id&limit=1000');

            if ($resultado['error']) {
                $error = (string)$resultado['mensaje'];
                break; // si Supabase no responde, no se repite el intento 20 veces
            }

            $filas[] = ['n' => (int)$numero, 'nombre' => (string)$meta['nombre'], 'total' => count($resultado['datos'])];
        }

        return ['hora' => time(), 'filas' => $filas, 'error' => $error];
    }

    /** Prueba de conexión: muestra qué responde Supabase en las tablas que alimentan las asignaciones. */
    public function diagnostico(): void
    {
        $pruebas = [];

        foreach ([
            'tbl_18_usuarios'    => 'select=id,usuario,nombre,rol,estatus&order=id.asc&limit=1000',
            'tbl_18_m1_base'     => 'select=id&limit=1000',
            'rel_18_m1_entidad'  => 'select=id&limit=1000',
        ] as $tabla => $filtros) {
            $r = Supabase::consultar($tabla, 'GET', [], $filtros);
            $pruebas[] = ['tabla' => $tabla, 'error' => $r['error'], 'mensaje' => (string)$r['mensaje'], 'filas' => $r['datos']];
        }

        View::render('inicio/diagnostico', [
            'tituloPagina' => 'Diagnóstico de conexión',
            'menuActivo'   => 'diagnostico',
            'pruebas'      => $pruebas,
        ]);
    }

    public function modulos(): void
    {
        View::render('inicio/modulos', [
            'tituloPagina' => 'Módulos del sistema',
            'menuActivo'   => 'modulos',
            'modulos'      => modulos_config(),
        ]);
    }

    public function noEncontrado(): void
    {
        http_response_code(404);
        View::render('inicio/error404', ['tituloPagina' => 'Página no encontrada', 'menuActivo' => '']);
    }
}
