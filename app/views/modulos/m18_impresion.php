<?php
/**
 * Vista del Módulo 18: Impresión Térmica ESC/POS & Vouchers.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#374151';
$guia = ['Registra cada impresora térmica ESC/POS con su tipo de conexión.', 'Si la conexión es por red, la dirección IP es obligatoria y debe ser válida.', 'Elige la plantilla del voucher que imprimirá cada equipo.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
