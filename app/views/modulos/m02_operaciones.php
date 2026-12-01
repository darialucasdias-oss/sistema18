<?php
/**
 * Vista del Módulo 2: Operaciones & Procesos de Negocio.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#d97706';
$guia = ['Registra cada servicio de carga con su origen, destino y fecha programada.', 'Marca «Urgente» sólo las operaciones que deben salir el mismo día.', 'El peso se indica en toneladas (máximo 100 t por operación).'];

require APP_PATH . '/views/modulos/_crud.php';
?>
