<?php
/**
 * Vista del Módulo 1: Core & Configuración Central.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#1769aa';
$guia = ['Usa «Catálogo» para listas maestras (tipos de unidad, estados, zonas).', 'Los parámetros con acceso «Restringido» sólo deben editarlos administradores.', 'En la pestaña Configuración guarda valores como moneda, zona horaria o límites del sistema.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
