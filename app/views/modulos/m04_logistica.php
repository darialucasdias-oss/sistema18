<?php
/**
 * Vista del Módulo 4: Logística, Kardex & Inventarios.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#7354b8';
$guia = ['El SKU identifica el artículo en el kardex; no lo repitas.', 'Cuando el stock actual es menor o igual al mínimo se cuenta como «Stock bajo».', 'El valor del inventario es stock actual × costo unitario.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
