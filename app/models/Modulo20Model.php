<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 20: Analytics, Dashboards & Exportación.
 * Tablas: tbl_18_m20_base (con campos propios), tbl_18_m20_config, rel_18_m20_entidad.
 */
final class Modulo20Model extends ModuloModel
{
    protected int $numero = 20;
    protected string $grupoExtra = 'Definición del indicador';

    protected function camposExtra(): array
    {
        return [
            'nombre_indicador' => ['label' => 'Nombre del indicador', 'tipo' => 'text', 'requerido' => true, 'max' => 120],
            'tipo_grafico' => ['label' => 'Tipo de gráfico', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Barras' => 'Barras', 'Líneas' => 'Líneas', 'Torta' => 'Torta', 'Tabla' => 'Tabla']],
            'fuente_modulo' => ['label' => 'Módulo fuente (1 a 20)', 'tipo' => 'number', 'requerido' => true, 'min' => 1, 'max' => 20],
            'meta' => ['label' => 'Meta', 'tipo' => 'decimal', 'min' => 0],
            'valor_actual' => ['label' => 'Valor actual', 'tipo' => 'decimal', 'min' => 0],
            'frecuencia' => ['label' => 'Actualización', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Diaria' => 'Diaria', 'Semanal' => 'Semanal', 'Mensual' => 'Mensual']],
            'formato_exportacion' => ['label' => 'Exportación', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['PDF' => 'PDF', 'Excel' => 'Excel', 'CSV' => 'CSV']],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['nombre_indicador', 'tipo_grafico', 'meta', 'valor_actual'];
    }
}
