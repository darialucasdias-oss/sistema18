<?php
declare(strict_types=1);

/** Pantalla de usuarios del sistema (tbl_18_usuarios): listar, registrar, editar y eliminar. */
final class UsuarioController extends Controller
{
    private UsuarioModel $modelo;

    public function __construct()
    {
        $this->modelo = new UsuarioModel();
    }

    /** GET: muestra el formulario y la tabla. */
    public function index(): void
    {
        $this->mostrar();
    }

    /** POST: registrar, actualizar o eliminar. */
    public function procesar(): void
    {
        if (!Csrf::verificar($_POST['csrf_token'] ?? null)) {
            $this->mostrar('La sesión del formulario no es válida. Recarga la página e inténtalo de nuevo.');
            return;
        }

        $accion = (string)($_POST['accion'] ?? '');
        $id = trim((string)($_POST['id'] ?? ''));

        if ($accion === 'eliminar') {
            $resultado = $this->modelo->eliminar($id);

            if ($resultado['error']) {
                $this->mostrar($resultado['mensaje']);
                return;
            }

            $this->terminar('Se eliminó el usuario correctamente.');
        }

        if ($accion === 'registrar' || $accion === 'actualizar') {
            $editando = $accion === 'actualizar';
            [$datos, $errores] = $this->modelo->validar($_POST, $editando ? $id : '');

            if ($errores) {
                $this->mostrar(implode(' ', $errores), $_POST, $editando ? $id : '');
                return;
            }

            $resultado = $editando ? $this->modelo->actualizar($id, $datos) : $this->modelo->crear($datos);

            if ($resultado['error']) {
                $this->mostrar($resultado['mensaje'], $_POST, $editando ? $id : '');
                return;
            }

            $this->terminar($editando ? 'Se actualizó el usuario correctamente.' : 'Se registró el usuario correctamente.');
        }

        $this->mostrar('Acción no reconocida.');
    }

    /** Patrón Post-Redirect-Get: evita reenviar el formulario al recargar. */
    private function terminar(string $mensaje): never
    {
        $this->flash('ok', $mensaje);
        $this->redirigir(['ruta' => 'usuarios']);
    }

    private function mostrar(string $error = '', array $previos = [], string $idEditar = ''): void
    {
        $flash = $this->tomarFlash();
        $mensaje = ($flash['tipo'] ?? '') === 'ok' ? (string)$flash['mensaje'] : '';

        if ($idEditar === '') {
            $idEditar = trim((string)($_GET['editar'] ?? ''));
        }

        $listado = $this->modelo->listar();
        $registros = $listado['datos'];

        if ($listado['error']) {
            $error = $error !== '' ? $error : $listado['mensaje'];
            $registros = [];
        }

        // Valores del formulario (las contraseñas nunca se devuelven al navegador)
        $valores = ['usuario' => '', 'nombre' => '', 'email' => '', 'rol' => 'operador', 'estatus' => '1'];
        $editando = '';

        if ($idEditar !== '' && Model::idValido($idEditar)) {
            $actual = null;

            foreach ($registros as $fila) {
                if ((string)($fila['id'] ?? '') === $idEditar) {
                    $actual = $fila;
                    break;
                }
            }

            if ($actual === null) {
                $actual = $this->modelo->obtener($idEditar)['datos'][0] ?? null;
            }

            if (is_array($actual)) {
                foreach (array_keys($valores) as $campo) {
                    $valores[$campo] = (string)($actual[$campo] ?? '');
                }

                $editando = $idEditar;
            }
        }

        foreach (array_keys($valores) as $campo) {
            if (isset($previos[$campo]) && is_string($previos[$campo])) {
                $valores[$campo] = $previos[$campo];
            }
        }

        $roles = UsuarioModel::ROLES;

        if ($valores['rol'] !== '' && !isset($roles[$valores['rol']])) {
            $roles[$valores['rol']] = $valores['rol'];
        }

        $activos = count(array_filter($registros, static fn(array $r): bool => (string)($r['estatus'] ?? '') === '1'));
        $admins = count(array_filter($registros, static fn(array $r): bool => ($r['rol'] ?? '') === 'administrador'));

        View::render('usuarios/index', [
            'tituloPagina' => 'Usuarios del sistema',
            'menuActivo'   => 'usuarios',
            'registros'    => $registros,
            'valores'      => $valores,
            'idEditar'     => $editando,
            'roles'        => $roles,
            'resumen'      => [['Total de usuarios', count($registros)], ['Activos', $activos], ['Administradores', $admins]],
            'mensaje'      => $mensaje,
            'error'        => $error,
            'token'        => Csrf::token(),
        ]);
    }
}
