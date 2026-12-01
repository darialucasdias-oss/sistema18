<?php
/**
 * Vista del Módulo 8: Mantenimiento Preventivo & Correctivo.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#c2410c';
$guia = ['Registra una orden por unidad y por tipo de mantenimiento.', 'Los correctivos son reparaciones por falla; los preventivos se programan por kilometraje o fecha.', 'Indica el taller y el costo estimado para controlar el gasto de la flota.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
