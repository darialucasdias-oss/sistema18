<?php
/**
 * Vista del Módulo 11: Gestión de Proveedores & Compras.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#0369a1';
$guia = ['El RUC debe tener exactamente 11 dígitos.', 'La calificación va de 1 (deficiente) a 5 (excelente).', 'Los proveedores a crédito aparecen en el indicador «Con crédito».'];

require APP_PATH . '/views/modulos/_crud.php';
?>
