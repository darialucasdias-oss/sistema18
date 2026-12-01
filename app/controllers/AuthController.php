<?php
declare(strict_types=1);

/** Registro y acceso de cuentas del sistema. */
final class AuthController extends Controller
{
    private UsuarioModel $usuarios;

    public function __construct()
    {
        $this->usuarios = new UsuarioModel();
    }

    public function login(string $error = '', string $identificador = ''): void
    {
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirigir(['ruta' => 'panel']);
        }

        View::render('auth/login', [
            'tituloPagina' => 'Iniciar sesión',
            'error' => $error,
            'identificador' => $identificador,
            'token' => Csrf::token(),
        ], 'auth');
    }

    public function iniciarSesion(): void
    {
        if (!Csrf::verificar($_POST['csrf_token'] ?? null)) {
            $this->login('La sesión del formulario venció. Recarga e inténtalo de nuevo.');
            return;
        }

        $identificador = trim((string)($_POST['identificador'] ?? ''));
        $clave = (string)($_POST['password'] ?? '');
        if ($identificador === '' || $clave === '') {
            $this->login('Escribe tu usuario o correo y tu contraseña.', $identificador);
            return;
        }

        $resultado = $this->usuarios->buscarCredenciales($identificador);
        if ($resultado['error']) {
            $this->login('No se pudo consultar la cuenta. Revisa la conexión con la base de datos.', $identificador);
            return;
        }

        $usuario = $resultado['datos'][0] ?? null;
        if (!is_array($usuario)
            || (string)($usuario['estatus'] ?? '') !== '1'
            || !password_verify($clave, (string)($usuario['password_hash'] ?? ''))) {
            $this->login('El usuario/correo o la contraseña no son correctos, o la cuenta está inactiva.', $identificador);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (string)$usuario['id'];
        $_SESSION['usuario_nombre'] = (string)$usuario['nombre'];
        $_SESSION['usuario_login'] = (string)$usuario['usuario'];
        $_SESSION['usuario_rol'] = (string)$usuario['rol'];

        $this->redirigir(['ruta' => 'panel']);
    }

    public function registro(string $error = '', array $previos = []): void
    {
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirigir(['ruta' => 'panel']);
        }

        View::render('auth/registro', [
            'tituloPagina' => 'Crear cuenta',
            'error' => $error,
            'valores' => [
                'usuario' => (string)($previos['usuario'] ?? ''),
                'nombre' => (string)($previos['nombre'] ?? ''),
                'email' => (string)($previos['email'] ?? ''),
            ],
            'token' => Csrf::token(),
        ], 'auth');
    }

    public function registrar(): void
    {
        if (!Csrf::verificar($_POST['csrf_token'] ?? null)) {
            $this->registro('La sesión del formulario venció. Recarga e inténtalo de nuevo.', $_POST);
            return;
        }

        $resultado = $this->usuarios->registrarCuenta($_POST);
        if ($resultado['error']) {
            $mensaje = str_contains(strtolower($resultado['mensaje']), 'duplicate key')
                || str_contains(strtolower($resultado['mensaje']), 'unique')
                ? 'Ese usuario o correo ya está registrado.'
                : $resultado['mensaje'];
            $this->registro($mensaje, $_POST);
            return;
        }

        $cuenta = $resultado['datos'][0] ?? null;
        if (!is_array($cuenta)) {
            $this->login('La cuenta se creó. Ahora inicia sesión con tus datos.', (string)($_POST['usuario'] ?? ''));
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (string)($cuenta['id'] ?? '');
        $_SESSION['usuario_nombre'] = (string)($cuenta['nombre'] ?? $_POST['nombre'] ?? '');
        $_SESSION['usuario_login'] = (string)($cuenta['usuario'] ?? $_POST['usuario'] ?? '');
        $_SESSION['usuario_rol'] = (string)($cuenta['rol'] ?? 'operador');

        $this->redirigir(['ruta' => 'panel']);
    }

    public function salir(): never
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verificar($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            exit('Solicitud no válida.');
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parametros = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $parametros['path'], $parametros['domain'], $parametros['secure'], $parametros['httponly']);
        }
        session_destroy();

        header('Location: ' . enlace(['ruta' => 'login']));
        exit;
    }
}
