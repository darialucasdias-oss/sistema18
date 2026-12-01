<?php
declare(strict_types=1);

/** Controlador base: redirecciones y mensajes flash. */
abstract class Controller
{
    protected function redirigir(array $parametros): never
    {
        header('Location: ' . enlace($parametros));
        exit;
    }

    protected function flash(string $tipo, string $mensaje): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    /** Devuelve y borra el mensaje flash pendiente: ['tipo' => 'ok'|'error', 'mensaje' => '...']. */
    protected function tomarFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return is_array($flash) ? $flash : [];
    }
}
