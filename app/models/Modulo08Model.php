<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 8: Mantenimiento Preventivo & Correctivo.
 * Tablas: tbl_18_m8_base (con campos propios), tbl_18_m8_config, rel_18_m8_entidad.
 */
final class Modulo08Model extends ModuloModel
{
    protected int $numero = 8;
    protected string $grupoExtra = 'Orden de mantenimiento';

    protected function camposExtra(): array
    {
        return [
            'placa_unidad' => ['label' => 'Placa de la unidad', 'tipo' => 'text', 'requerido' => true, 'max' => 15],
            'tipo_mantenimiento' => ['label' => 'Tipo de mantenimiento', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Preventivo' => 'Preventivo', 'Correctivo' => 'Correctivo', 'Predictivo' => 'Predictivo']],
            'fecha_programada' => ['label' => 'Fecha programada', 'tipo' => 'date', 'requerido' => true],
            'kilometraje' => ['label' => 'Kilometraje', 'tipo' => 'number', 'min' => 0],
            'costo_estimado' => ['label' => 'Costo estimado', 'tipo' => 'decimal', 'min' => 0],
            'taller' => ['label' => 'Taller', 'tipo' => 'text', 'max' => 100],
            'prioridad' => ['label' => 'Prioridad', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Baja' => 'Baja', 'Media' => 'Media', 'Alta' => 'Alta', 'Urgente' => 'Urgente'], 'colores' => ['Baja' => 'activo', 'Media' => 'pendiente', 'Alta' => 'inactivo', 'Urgente' => 'inactivo']],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['placa_unidad', 'tipo_mantenimiento', 'fecha_programada', 'prioridad'];
    }
}
