<?php
/**
 * Vista del Módulo 15: Automatización de Flujos de Trabajo.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#6d28d9';
$guia = ['Un flujo une un evento disparador con una acción (por ejemplo: «Documento por vencer» → «Notificar»).', 'La condición es opcional y afina cuándo se ejecuta.', 'Los flujos inmediatos se ejecutan en cuanto ocurre el evento.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
