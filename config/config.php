<?php
declare(strict_types=1);

/**
 * Configuración general de SISTEMA 18.
 * Las credenciales pueden definirse como variables de entorno
 * (SUPABASE_URL y SUPABASE_KEY); si no existen se usan los valores de abajo.
 */

define('APP_VERSION', '1.4.0');
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

define('SUPABASE_URL', getenv('SUPABASE_URL') ?: 'https://lhngvduuluuivsaomsab.supabase.co');
define('SUPABASE_KEY', getenv('SUPABASE_KEY') ?: 'sb_publishable_fGez5oPjZW5CyanP5Ccj2A_tya-tekY');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autocarga de clases: core/, app/models/ y app/controllers/
spl_autoload_register(static function (string $clase): void {
    foreach (['core', 'app/models', 'app/controllers'] as $carpeta) {
        $archivo = BASE_PATH . '/' . $carpeta . '/' . $clase . '.php';

        if (is_file($archivo)) {
            require_once $archivo;
            return;
        }
    }
});

require_once BASE_PATH . '/config/helpers.php';
