<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 11: Gestión de Proveedores & Compras.
 * Tablas: tbl_18_m11_base (con campos propios), tbl_18_m11_config, rel_18_m11_entidad.
 */
final class Modulo11Model extends ModuloModel
{
    protected int $numero = 11;
    protected string $grupoExtra = 'Ficha del proveedor';

    protected function camposExtra(): array
    {
        return [
            'ruc' => ['label' => 'RUC', 'tipo' => 'text', 'requerido' => true, 'max' => 11],
            'razon_social' => ['label' => 'Razón social', 'tipo' => 'text', 'requerido' => true, 'max' => 150],
            'contacto' => ['label' => 'Persona de contacto', 'tipo' => 'text', 'max' => 80],
            'telefono' => ['label' => 'Teléfono', 'tipo' => 'text', 'max' => 20],
            'categoria' => ['label' => 'Categoría', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Combustible' => 'Combustible', 'Repuestos' => 'Repuestos', 'Servicios' => 'Servicios', 'Transporte' => 'Transporte', 'Otros' => 'Otros']],
            'condicion_pago' => ['label' => 'Condición de pago', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Contado' => 'Contado', '15 días' => '15 días', '30 días' => '30 días', '60 días' => '60 días']],
            'calificacion' => ['label' => 'Calificación (1 a 5)', 'tipo' => 'number', 'min' => 1, 'max' => 5],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['ruc', 'razon_social', 'categoria', 'condicion_pago'];
    }

    protected function reglasBase(array $datos): array
    {
        if (!empty($datos['ruc']) && !preg_match('/^\d{11}$/', (string)$datos['ruc'])) {
            return [$datos, ['El RUC debe tener exactamente 11 dígitos.']];
        }

        return [$datos, []];
    }
}
