<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 4: Logística, Kardex & Inventarios.
 * Tablas: tbl_18_m4_base (con campos propios), tbl_18_m4_config, rel_18_m4_entidad.
 */
final class Modulo04Model extends ModuloModel
{
    protected int $numero = 4;
    protected string $grupoExtra = 'Ficha del artículo';

    protected function camposExtra(): array
    {
        return [
            'sku' => ['label' => 'SKU', 'tipo' => 'text', 'requerido' => true, 'max' => 40],
            'categoria' => ['label' => 'Categoría', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Repuestos' => 'Repuestos', 'Lubricantes' => 'Lubricantes', 'Neumáticos' => 'Neumáticos', 'Herramientas' => 'Herramientas', 'Carga' => 'Carga']],
            'unidad_medida' => ['label' => 'Unidad de medida', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Unidad' => 'Unidad', 'Litro' => 'Litro', 'Kg' => 'Kg', 'Caja' => 'Caja']],
            'stock_actual' => ['label' => 'Stock actual', 'tipo' => 'number', 'requerido' => true, 'min' => 0],
            'stock_minimo' => ['label' => 'Stock mínimo', 'tipo' => 'number', 'requerido' => true, 'min' => 0],
            'costo_unitario' => ['label' => 'Costo unitario', 'tipo' => 'decimal', 'min' => 0],
            'ubicacion_almacen' => ['label' => 'Ubicación en almacén', 'tipo' => 'text', 'max' => 60],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['sku', 'categoria', 'stock_actual', 'stock_minimo'];
    }
}
