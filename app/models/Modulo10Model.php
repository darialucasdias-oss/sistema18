<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 10: Finanzas Operativas & Costeo Analítico.
 * Tablas: tbl_18_m10_base (con campos propios), tbl_18_m10_config, rel_18_m10_entidad.
 */
final class Modulo10Model extends ModuloModel
{
    protected int $numero = 10;
    protected string $grupoExtra = 'Movimiento económico';

    protected function camposExtra(): array
    {
        return [
            'concepto' => ['label' => 'Concepto', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Combustible' => 'Combustible', 'Peajes' => 'Peajes', 'Mantenimiento' => 'Mantenimiento', 'Salarios' => 'Salarios', 'Seguros' => 'Seguros', 'Otros' => 'Otros']],
            'monto' => ['label' => 'Monto', 'tipo' => 'decimal', 'requerido' => true, 'min' => 0.01],
            'moneda' => ['label' => 'Moneda', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['PEN' => 'PEN', 'USD' => 'USD']],
            'centro_costo' => ['label' => 'Centro de costo', 'tipo' => 'text', 'requerido' => true, 'max' => 80],
            'fecha_registro' => ['label' => 'Fecha del gasto', 'tipo' => 'date', 'requerido' => true],
            'comprobante' => ['label' => 'N.º de comprobante', 'tipo' => 'text', 'max' => 40],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['concepto', 'monto', 'moneda', 'centro_costo'];
    }
}
