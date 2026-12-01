<?php
/**
 * Vista del Módulo 5: Gestión de Usuarios & Control de Accesos.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#c04469';
$guia = ['Define el perfil de acceso de cada usuario: rol, área y verificación en dos pasos.', 'Los administradores deberían tener siempre la verificación en dos pasos activa.', 'Las cuentas para iniciar sesión viven en tbl_18_usuarios; aquí se registra el control de accesos.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
