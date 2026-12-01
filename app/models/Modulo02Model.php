<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 2: Operaciones & Procesos de Negocio.
 * Tablas: tbl_18_m2_base (con campos propios), tbl_18_m2_config, rel_18_m2_entidad.
 */
final class Modulo02Model extends ModuloModel
{
    protected int $numero = 2;
    protected string $grupoExtra = 'Datos de la operación';

    protected function camposExtra(): array
    {
        return [
            'tipo_operacion' => ['label' => 'Tipo de operación', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Carga' => 'Carga', 'Descarga' => 'Descarga', 'Traslado' => 'Traslado', 'Transbordo' => 'Transbordo']],
            'origen' => ['label' => 'Origen', 'tipo' => 'text', 'requerido' => true, 'max' => 120],
            'destino' => ['label' => 'Destino', 'tipo' => 'text', 'requerido' => true, 'max' => 120],
            'fecha_programada' => ['label' => 'Fecha programada', 'tipo' => 'date', 'requerido' => true],
            'prioridad' => ['label' => 'Prioridad', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Baja' => 'Baja', 'Media' => 'Media', 'Alta' => 'Alta', 'Urgente' => 'Urgente'], 'colores' => ['Baja' => 'activo', 'Media' => 'pendiente', 'Alta' => 'inactivo', 'Urgente' => 'inactivo']],
            'peso_toneladas' => ['label' => 'Peso (toneladas)', 'tipo' => 'decimal', 'min' => 0, 'max' => 100],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_operacion', 'origen', 'destino', 'prioridad'];
    }
}
