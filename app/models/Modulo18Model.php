<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 18: Impresión Térmica ESC/POS & Vouchers.
 * Tablas: tbl_18_m18_base (con campos propios), tbl_18_m18_config, rel_18_m18_entidad.
 */
final class Modulo18Model extends ModuloModel
{
    protected int $numero = 18;
    protected string $grupoExtra = 'Configuración de impresión';

    protected function camposExtra(): array
    {
        return [
            'nombre_impresora' => ['label' => 'Nombre de la impresora', 'tipo' => 'text', 'requerido' => true, 'max' => 80],
            'tipo_conexion' => ['label' => 'Tipo de conexión', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['USB' => 'USB', 'Red' => 'Red', 'Bluetooth' => 'Bluetooth']],
            'direccion_ip' => ['label' => 'Dirección IP (sólo si es por red)', 'tipo' => 'text', 'max' => 45],
            'ancho_papel' => ['label' => 'Ancho de papel', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['58 mm' => '58 mm', '80 mm' => '80 mm']],
            'plantilla' => ['label' => 'Plantilla', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Voucher de despacho' => 'Voucher de despacho', 'Ticket de peso' => 'Ticket de peso', 'Recibo de pago' => 'Recibo de pago']],
            'copias' => ['label' => 'Número de copias', 'tipo' => 'number', 'requerido' => true, 'min' => 1, 'max' => 5],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['nombre_impresora', 'tipo_conexion', 'ancho_papel', 'plantilla'];
    }

    protected function reglasBase(array $datos): array
    {
        if (($datos['tipo_conexion'] ?? '') === 'Red') {
            if (empty($datos['direccion_ip']) || !filter_var($datos['direccion_ip'], FILTER_VALIDATE_IP)) {
                return [$datos, ['Una impresora por red necesita una dirección IP válida.']];
            }
        }

        return [$datos, []];
    }
}
