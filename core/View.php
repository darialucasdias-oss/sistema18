<?php
declare(strict_types=1);

/** Renderiza vistas de app/views dentro de un layout. */
final class View
{
    /**
     * @param string $vista  Ruta relativa a app/views, sin extensión (ej. "modulos/m01_core").
     * @param array  $datos  Variables disponibles dentro de la vista.
     * @param string $layout Layout de app/views/layouts; '' para renderizar sin layout.
     */
    public static function render(string $vista, array $datos = [], string $layout = 'main'): void
    {
        $contenido = self::capturar(APP_PATH . '/views/' . $vista . '.php', $datos);

        if ($layout === '') {
            echo $contenido;
            return;
        }

        $datos['contenido'] = $contenido;
        echo self::capturar(APP_PATH . '/views/layouts/' . $layout . '.php', $datos);
    }

    private static function capturar(string $archivo, array $datos): string
    {
        if (!is_file($archivo)) {
            http_response_code(500);
            return 'Vista no encontrada.';
        }

        extract($datos, EXTR_SKIP);
        ob_start();
        require $archivo;

        return (string)ob_get_clean();
    }
}
