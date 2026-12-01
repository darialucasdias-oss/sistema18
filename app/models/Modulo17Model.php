<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 17: Generación de Reportes PDF Administrativos.
 * Tablas: tbl_18_m17_base (con campos propios), tbl_18_m17_config, rel_18_m17_entidad.
 */
final class Modulo17Model extends ModuloModel
{
    protected int $numero = 17;
    protected string $grupoExtra = 'Configuración del reporte';

    protected function camposExtra(): array
    {
        return [
            'tipo_reporte' => ['label' => 'Frecuencia del reporte', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Diario' => 'Diario', 'Semanal' => 'Semanal', 'Mensual' => 'Mensual', 'Bajo demanda' => 'Bajo demanda']],
            'formato' => ['label' => 'Formato de salida', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['PDF' => 'PDF', 'Excel' => 'Excel']],
            'destinatarios' => ['label' => 'Destinatarios', 'tipo' => 'text', 'max' => 255],
            'responsable' => ['label' => 'Responsable', 'tipo' => 'text', 'max' => 80],
            'ultima_generacion' => ['label' => 'Última generación', 'tipo' => 'date'],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_reporte', 'formato', 'responsable', 'ultima_generacion'];
    }
}
