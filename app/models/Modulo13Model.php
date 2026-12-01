<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 13: Integración de Sensores IoT & Dispositivos.
 * Tablas: tbl_18_m13_base (con campos propios), tbl_18_m13_config, rel_18_m13_entidad.
 */
final class Modulo13Model extends ModuloModel
{
    protected int $numero = 13;
    protected string $grupoExtra = 'Ficha del dispositivo';

    protected function camposExtra(): array
    {
        return [
            'tipo_sensor' => ['label' => 'Tipo de sensor', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['GPS' => 'GPS', 'Temperatura' => 'Temperatura', 'Combustible' => 'Combustible', 'Presión de neumáticos' => 'Presión de neumáticos', 'Peso' => 'Peso']],
            'numero_serie' => ['label' => 'Número de serie', 'tipo' => 'text', 'requerido' => true, 'max' => 60],
            'marca' => ['label' => 'Marca', 'tipo' => 'text', 'max' => 60],
            'placa_unidad' => ['label' => 'Unidad instalada (placa)', 'tipo' => 'text', 'max' => 15],
            'intervalo_seg' => ['label' => 'Intervalo de lectura (seg)', 'tipo' => 'number', 'min' => 1, 'max' => 3600],
            'fecha_instalacion' => ['label' => 'Fecha de instalación', 'tipo' => 'date'],
            'nivel_bateria' => ['label' => 'Batería (%)', 'tipo' => 'number', 'min' => 0, 'max' => 100],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_sensor', 'numero_serie', 'placa_unidad', 'nivel_bateria'];
    }
}
