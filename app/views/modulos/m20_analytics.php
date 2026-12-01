<?php
/**
 * Vista del Módulo 20: Analytics, Dashboards & Exportación.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#be123c';
$guia = ['Cada indicador toma sus datos de un módulo fuente (1 a 20).', 'Compara el valor actual contra la meta para saber si se cumple.', 'Elige el formato en que se exportará el tablero (PDF, Excel o CSV).'];

require APP_PATH . '/views/modulos/_crud.php';
?>
