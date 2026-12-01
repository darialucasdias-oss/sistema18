<?php
/**
 * Vista del Módulo 13: Integración de Sensores IoT & Dispositivos.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#0f766e';
$guia = ['Registra cada sensor con su número de serie y la unidad donde está instalado.', 'El intervalo de lectura va de 1 a 3600 segundos.', 'Batería menor a 20 % se cuenta como alerta en los indicadores.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
