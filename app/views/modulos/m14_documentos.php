<?php
/**
 * Vista del Módulo 14: Gestión Documental & Expedientes Digitales.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#854d0e';
$guia = ['Guarda licencias, SOAT, revisiones técnicas y pólizas con su fecha de vencimiento.', 'El vencimiento no puede ser anterior a la emisión.', 'Los indicadores muestran los documentos vencidos y los que vencen en 30 días.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
