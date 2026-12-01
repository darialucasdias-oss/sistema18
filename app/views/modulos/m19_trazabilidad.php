<?php
/**
 * Vista del Módulo 19: Trazabilidad QR & Validación Criptográfica.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#4338ca';
$guia = ['El hash de validación se genera solo a partir del código, el contenido del QR y la fecha.', 'Elige SHA-256 (por defecto) o SHA-512 según el nivel de seguridad requerido.', 'Marca «Sí» en Validado cuando el código ya fue verificado en campo.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
