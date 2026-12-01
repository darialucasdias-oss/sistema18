<?php
/**
 * Vista del Módulo 7: Planificación & Programación Operativa.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#2563eb';
$guia = ['Cada plan tiene fechas de inicio y fin; el fin no puede ser anterior al inicio.', 'Actualiza el avance (%) conforme se cumple el plan.', 'Un plan se cuenta como «Vencido» si su fecha de fin ya pasó y no llegó al 100 %.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
