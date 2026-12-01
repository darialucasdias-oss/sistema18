<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 3: Telemetría & Monitoreo en Tiempo Real.
 * Tablas: tbl_18_m3_base (con campos propios), tbl_18_m3_config, rel_18_m3_entidad.
 */
final class Modulo03Model extends ModuloModel
{
    protected int $numero = 3;
    protected string $grupoExtra = 'Lectura de telemetría';

    protected function camposExtra(): array
    {
        return [
            'placa' => ['label' => 'Placa de la unidad', 'tipo' => 'text', 'requerido' => true, 'max' => 15],
            'latitud' => ['label' => 'Latitud', 'tipo' => 'decimal', 'requerido' => true, 'dec' => 6, 'min' => -90, 'max' => 90],
            'longitud' => ['label' => 'Longitud', 'tipo' => 'decimal', 'requerido' => true, 'dec' => 6, 'min' => -180, 'max' => 180],
            'velocidad_kmh' => ['label' => 'Velocidad (km/h)', 'tipo' => 'number', 'min' => 0, 'max' => 200],
            'nivel_combustible' => ['label' => 'Combustible (%)', 'tipo' => 'number', 'min' => 0, 'max' => 100],
            'estado_motor' => ['label' => 'Estado del motor', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Encendido' => 'Encendido', 'Ralentí' => 'Ralentí', 'Apagado' => 'Apagado'], 'colores' => ['Encendido' => 'activo', 'Ralentí' => 'pendiente', 'Apagado' => 'inactivo']],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['placa', 'velocidad_kmh', 'nivel_combustible', 'estado_motor'];
    }
}
