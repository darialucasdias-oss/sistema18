<?php
declare(strict_types=1);

/**
 * Front controller de SISTEMA 18.
 *
 *   index.php                            → inicio
 *   index.php?ruta=panel                 → panel de control (gráficos)
 *   index.php?ruta=usuarios              → usuarios del sistema (tbl_18_usuarios)
 *   index.php?ruta=modulos               → los 20 módulos
 *   index.php?ruta=modulo&n=1&tab=base   → módulo 1 (tab: base | config | rel)
 *   index.php?ruta=diagnostico           → prueba la conexión con Supabase
 *   index.php?ruta=reportes              → lista de reportes PDF
 *   index.php?ruta=reporte&n=1           → reporte 1 (POST = emitir)
 */

require_once __DIR__ . '/config/config.php';

$ruta = (string)($_GET['ruta'] ?? 'inicio');
$n = filter_var($_GET['n'] ?? null, FILTER_VALIDATE_INT);
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// Sólo el inicio de sesión y el registro son públicos.
if ($ruta === 'login') {
    $auth = new AuthController();
    $esPost ? $auth->iniciarSesion() : $auth->login();
    exit;
}

if ($ruta === 'registro') {
    $auth = new AuthController();
    $esPost ? $auth->registrar() : $auth->registro();
    exit;
}

if ($ruta === 'salir') {
    (new AuthController())->salir();
    exit;
}

if (empty($_SESSION['usuario_id']) && $ruta !== 'inicio') {
    header('Location: ' . enlace(['ruta' => 'login']));
    exit;
}

if ($ruta === 'usuarios' && ($_SESSION['usuario_rol'] ?? '') !== 'administrador') {
    http_response_code(403);
    exit('Sólo una cuenta administradora puede gestionar usuarios.');
}

switch ($ruta) {
    case 'inicio':
        (new InicioController())->inicio();
        break;

    case 'panel':
        (new InicioController())->panel();
        break;

    case 'usuarios':
        $esPost ? (new UsuarioController())->procesar() : (new UsuarioController())->index();
        break;

    case 'diagnostico':
        (new InicioController())->diagnostico();
        break;

    case 'modulos':
        (new InicioController())->modulos();
        break;

    case 'modulo':
        if ($n === false || !isset(modulos_config()[$n])) {
            (new InicioController())->noEncontrado();
            break;
        }

        $clase = sprintf('Modulo%02dController', $n);
        $controlador = new $clase();
        $esPost ? $controlador->procesar() : $controlador->index();
        break;

    case 'reportes':
        (new ReporteController())->listado();
        break;

    case 'reporte':
        if ($n === false || !isset(reportes_config()[$n])) {
            (new InicioController())->noEncontrado();
            break;
        }

        $esPost ? (new ReporteController())->emitir($n) : (new ReporteController())->ver($n);
        break;

    default:
        (new InicioController())->noEncontrado();
}
