<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 15: Automatización de Flujos de Trabajo.
 * Tablas: tbl_18_m15_base (con campos propios), tbl_18_m15_config, rel_18_m15_entidad.
 */
final class Modulo15Model extends ModuloModel
{
    protected int $numero = 15;
    protected string $grupoExtra = 'Definición del flujo';

    protected function camposExtra(): array
    {
        return [
            'evento_disparador' => ['label' => 'Evento disparador', 'tipo' => 'text', 'requerido' => true, 'max' => 120],
            'accion' => ['label' => 'Acción a ejecutar', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Enviar correo' => 'Enviar correo', 'Crear tarea' => 'Crear tarea', 'Notificar' => 'Notificar', 'Bloquear unidad' => 'Bloquear unidad']],
            'frecuencia' => ['label' => 'Frecuencia', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Inmediata' => 'Inmediata', 'Diaria' => 'Diaria', 'Semanal' => 'Semanal', 'Mensual' => 'Mensual']],
            'condicion' => ['label' => 'Condición', 'tipo' => 'text', 'max' => 255],
            'ultima_ejecucion' => ['label' => 'Última ejecución', 'tipo' => 'date'],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['evento_disparador', 'accion', 'frecuencia', 'ultima_ejecucion'];
    }
}
