<?php
/**
 * Vista del Módulo 6: Auditoría & Trazabilidad Transaccional.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#475569';
$guia = ['Registra cada acción relevante: quién, qué entidad y cuándo.', 'Usa severidad «Crítica» para eliminaciones masivas, errores graves o accesos sospechosos.', 'La IP de origen ayuda a rastrear accesos desde equipos desconocidos.'];

require APP_PATH . '/views/modulos/_crud.php';
?>
