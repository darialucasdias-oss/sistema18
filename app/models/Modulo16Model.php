<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 16: Facturación Electrónica & Impuestos.
 * Tablas: tbl_18_m16_base (con campos propios), tbl_18_m16_config, rel_18_m16_entidad.
 */
final class Modulo16Model extends ModuloModel
{
    protected int $numero = 16;
    protected string $grupoExtra = 'Comprobante electrónico';

    protected function camposExtra(): array
    {
        return [
            'tipo_comprobante' => ['label' => 'Tipo de comprobante', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Factura' => 'Factura', 'Boleta' => 'Boleta', 'Nota de crédito' => 'Nota de crédito', 'Guía de remisión' => 'Guía de remisión']],
            'serie' => ['label' => 'Serie', 'tipo' => 'text', 'requerido' => true, 'max' => 4],
            'numero_comprobante' => ['label' => 'Número', 'tipo' => 'text', 'requerido' => true, 'max' => 10],
            'fecha_emision' => ['label' => 'Fecha de emisión', 'tipo' => 'date', 'requerido' => true],
            'subtotal' => ['label' => 'Subtotal', 'tipo' => 'decimal', 'requerido' => true, 'min' => 0],
            'igv' => ['label' => 'IGV (si se deja vacío: 18 %)', 'tipo' => 'decimal', 'min' => 0],
            'total' => ['label' => 'Total', 'tipo' => 'decimal', 'auto' => 'calculado'],
            'estado_sunat' => ['label' => 'Estado SUNAT', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Pendiente' => 'Pendiente', 'Aceptado' => 'Aceptado', 'Rechazado' => 'Rechazado', 'Anulado' => 'Anulado'], 'colores' => ['Pendiente' => 'pendiente', 'Aceptado' => 'activo', 'Rechazado' => 'inactivo', 'Anulado' => 'inactivo']],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_comprobante', 'serie', 'total', 'estado_sunat'];
    }

    protected function reglasBase(array $datos): array
    {
        $subtotal = (float)($datos['subtotal'] ?? 0);

        if (!isset($datos['igv'])) {
            $datos['igv'] = round($subtotal * 0.18, 2);
        }

        $datos['total'] = round($subtotal + (float)$datos['igv'], 2);

        return [$datos, []];
    }
}
