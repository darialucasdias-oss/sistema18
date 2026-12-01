<?php
/**
 * Vista del Módulo 10: Finanzas Operativas & Costeo Analítico.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#15803d';
$guia = ['Cada registro es un gasto o ingreso asignado a un centro de costo.', 'El monto debe ser mayor que cero; elige la moneda correcta (PEN o USD).', 'Los indicadores separan el total en soles y en dólares.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
