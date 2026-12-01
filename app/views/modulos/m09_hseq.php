<?php
/**
 * Vista del Módulo 9: Calidad, Inocuidad & Seguridad HSEQ.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#b91c1c';
$guia = ['Registra incidentes, accidentes, inspecciones y no conformidades con su severidad.', 'Todo evento «Grave» o «Crítico» debe tener acciones correctivas y un responsable.', 'Las capacitaciones también se registran aquí para evidenciar el cumplimiento.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
