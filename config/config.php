<?php
declare(strict_types=1);

/**
 * Configuración general de SISTEMA 18.
 * En producción usa SUPABASE_SECRET_KEY desde el entorno del servidor.
 * SUPABASE_KEY se conserva como clave publicable para desarrollo local.
 */

define('APP_VERSION', '1.4.0');
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

define('SUPABASE_URL', getenv('SUPABASE_URL') ?: 'https://lhngvduuluuivsaomsab.supabase.co');
$claveSecreta = getenv('SUPABASE_SECRET_KEY') ?: getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';
define('SUPABASE_KEY', $claveSecreta ?: (getenv('SUPABASE_KEY') ?: 'sb_publishable_fGez5oPjZW5CyanP5Ccj2A_tya-tekY'));
define('SUPABASE_USA_CLAVE_SECRETA', $claveSecreta !== '');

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
