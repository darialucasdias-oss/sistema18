<?php
/**
 * Vista del Módulo 16: Facturación Electrónica & Impuestos.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#047857';
$guia = ['El IGV se calcula automáticamente al 18 % del subtotal si lo dejas vacío.', 'El total siempre es subtotal + IGV y no se escribe a mano.', 'Revisa los comprobantes «Pendiente» o «Rechazado» antes del cierre del mes.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
