<?php
/**
 * Vista del Módulo 3: Telemetría & Monitoreo en Tiempo Real.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#0e8f8f';
$guia = ['Cada registro es una lectura de una unidad: placa, posición GPS y estado.', 'Latitud entre -90 y 90; longitud entre -180 y 180 (Lima ≈ -12.04, -77.03).', 'Un nivel de combustible menor a 20 % cuenta como alerta en los indicadores.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
