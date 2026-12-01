<?php
declare(strict_types=1);

/**
 * Controlador base de los módulos: lista, alta, edición y baja
 * sobre las pestañas base / config / rel del modelo del módulo.
 */
abstract class ModuloController extends Controller
{
    protected int $numero;
    protected string $vista;
    protected ModuloModel $modelo;

    abstract protected function crearModelo(): ModuloModel;

    public function __construct()
    {
        $this->modelo = $this->crearModelo();
    }

    /** GET: muestra la pestaña solicitada. */
    public function index(): void
    {
        $this->mostrar($this->pestanaActual());
    }

    /** POST: registrar, actualizar o eliminar. */
    public function procesar(): void
    {
        $tab = $this->pestanaActual();

        if (!Csrf::verificar($_POST['csrf_token'] ?? null)) {
            $this->mostrar($tab, 'La sesión del formulario no es válida. Recarga la página e inténtalo de nuevo.');
            return;
        }

        $entidad = $this->modelo->entidad($tab);
        $singular = (string)$entidad->definicion()['singular'];
        $accion = (string)($_POST['accion'] ?? '');
        $id = trim((string)($_POST['id'] ?? ''));

        if ($accion === 'eliminar') {
            $resultado = $entidad->eliminar($id);

            if ($resultado['error']) {
                $this->mostrar($tab, $resultado['mensaje']);
                return;
            }

            $this->terminar($tab, "Se eliminó el {$singular} correctamente.");
        }

        if ($accion === 'registrar' || $accion === 'actualizar') {
            [$datos, $errores] = $this->modelo->validar($tab, $_POST);

            if ($errores) {
                $this->mostrar($tab, implode(' ', $errores), $_POST, $accion === 'actualizar' ? $id : '');
                return;
            }

            $resultado = $accion === 'registrar'
                ? $entidad->crear($datos)
                : $entidad->actualizar($id, $datos);

            if ($resultado['error']) {
                $this->mostrar($tab, $resultado['mensaje'], $_POST, $accion === 'actualizar' ? $id : '');
                return;
            }

            $this->terminar(
                $tab,
                $accion === 'registrar'
                    ? "Se registró el {$singular} correctamente."
                    : "Se actualizó el {$singular} correctamente."
            );
        }

        $this->mostrar($tab, 'Acción no reconocida.');
    }

    // ---------------------------------------------------------------- Interno

    private function pestanaActual(): string
    {
        $tab = (string)($_GET['tab'] ?? 'base');

        return $this->modelo->entidad($tab) !== null ? $tab : 'base';
    }

    /** Patrón Post-Redirect-Get: evita reenviar el formulario al recargar. */
    private function terminar(string $tab, string $mensaje): never
    {
        $this->flash('ok', $mensaje);
        $this->redirigir(['ruta' => 'modulo', 'n' => $this->numero, 'tab' => $tab]);
    }

    protected function mostrar(string $tab, string $error = '', array $previos = [], string $idEditar = ''): void
    {
        $entidad = $this->modelo->entidad($tab);
        $definicion = $entidad->definicion();
        $busqueda = trim((string)($_GET['buscar'] ?? ''));

        $flash = $this->tomarFlash();
        $mensaje = ($flash['tipo'] ?? '') === 'ok' ? (string)$flash['mensaje'] : '';

        if ($idEditar === '') {
            $idEditar = trim((string)($_GET['editar'] ?? ''));
        }

        // Registros de la pestaña
        $listado = $entidad->listar($busqueda);
        $registros = $listado['datos'];

        if ($listado['error']) {
            $error = $error !== '' ? $error : $listado['mensaje'];
            $registros = [];
        }

        // Registro en edición
        $registroEditar = null;

        if ($idEditar !== '' && Model::idValido($idEditar)) {
            foreach ($registros as $fila) {
                if ((string)($fila['id'] ?? '') === $idEditar) {
                    $registroEditar = $fila;
                    break;
                }
            }

            if ($registroEditar === null) {
                $registroEditar = $entidad->obtener($idEditar)['datos'][0] ?? null;
            }
        }

        if ($registroEditar === null) {
            $idEditar = '';
        }

        // Valores del formulario: por defecto → registro → lo último escrito
        $valores = [];

        foreach ($entidad->campos() as $nombre => $campo) {
            if (!empty($campo['auto'])) {
                continue;
            }

            $valores[$nombre] = $campo['default'] ?? '';

            if ($registroEditar !== null && isset($registroEditar[$nombre])) {
                $valores[$nombre] = $registroEditar[$nombre];
            }

            if (isset($previos[$nombre]) && is_string($previos[$nombre])) {
                $valores[$nombre] = $previos[$nombre];
            }
        }

        // Listas desplegables alimentadas por otras tablas
        $opcionesRef = [];

        foreach ($entidad->campos() as $nombre => $campo) {
            if ($campo['tipo'] === 'ref') {
                $ref = $this->modelo->opcionesRef($tab, $nombre);
                $opcionesRef[$nombre] = $ref['opciones'];

                if ($ref['error'] && $error === '') {
                    $error = $ref['mensaje'];
                }
            }
        }

        $meta = modulos_config()[$this->numero];

        View::render($this->vista, [
            'tituloPagina' => 'Módulo ' . $this->numero . ' · ' . $meta['nombre'],
            'menuActivo'   => 'modulos',
            'modulo'       => $meta,
            'numero'       => $this->numero,
            'tab'          => $tab,
            'pestanas'     => $this->modelo->pestanas(),
            'entidad'      => $definicion,
            'registros'    => $registros,
            'valores'      => $valores,
            'idEditar'     => $idEditar,
            'opcionesRef'  => $opcionesRef,
            'resumen'      => $this->resumen($tab, $registros),
            'mensaje'      => $mensaje,
            'error'        => $error,
            'token'        => Csrf::token(),
            'busqueda'     => $busqueda,
        ]);
    }

    /** Indicadores de la parte superior de cada pestaña. */
    private function resumen(string $tab, array $registros): array
    {
        $total = count($registros);

        if ($tab === 'base') {
            return $this->resumenBase($registros);
        }

        if ($tab === 'config') {
            $versiones = array_map(static fn($r) => (string)($r['version'] ?? '1.0'), $registros);
            $modificados = count(array_filter($versiones, static fn($v) => $v !== '1.0'));
            usort($versiones, 'version_compare');

            return [
                ['Total de parámetros', $total],
                ['Versión más alta', $versiones ? end($versiones) : '—'],
                ['Parámetros modificados', $modificados],
            ];
        }

        $activas = count(array_filter($registros, static fn($r) => ($r['estado'] ?? '') === 'activo'));
        $pendientes = count(array_filter($registros, static fn($r) => ($r['estado'] ?? '') === 'pendiente'));

        return [['Total de asignaciones', $total], ['Activas', $activas], ['Pendientes', $pendientes]];
    }

    // -------------------------------------------- Indicadores (cada módulo los redefine)

    /** Indicadores de la pestaña base. Cada ModuloNNController los sobrescribe con los suyos. */
    protected function resumenBase(array $registros): array
    {
        $total = count($registros);
        $activos = $this->contarSi($registros, static fn($r) => (int)($r['estatus_id'] ?? 1) === 1);

        return [['Total de registros', $total], ['Activos', $activos], ['Inactivos', $total - $activos]];
    }

    protected function contar(array $registros, string $campo, string $valor): int
    {
        return $this->contarSi($registros, static fn($r) => ($r[$campo] ?? null) === $valor);
    }

    protected function contarSi(array $registros, callable $condicion): int
    {
        return count(array_filter($registros, $condicion));
    }

    protected function sumar(array $registros, string $campo): float
    {
        return array_sum(array_map(static fn($r) => (float)($r[$campo] ?? 0), $registros));
    }

    protected function promedio(array $registros, string $campo): float
    {
        $valores = array_filter(array_column($registros, $campo), static fn($v) => $v !== null && $v !== '');

        return $valores ? array_sum(array_map('floatval', $valores)) / count($valores) : 0.0;
    }

    protected function distintos(array $registros, string $campo): int
    {
        return count(array_unique(array_filter(array_column($registros, $campo), static fn($v) => $v !== null && $v !== '')));
    }

    protected function formato(float $numero): string
    {
        return number_format($numero, 2, '.', ',');
    }
}
