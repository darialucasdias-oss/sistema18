<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 7: Planificación & Programación Operativa.
 * Tablas: tbl_18_m7_base (con campos propios), tbl_18_m7_config, rel_18_m7_entidad.
 */
final class Modulo07Model extends ModuloModel
{
    protected int $numero = 7;
    protected string $grupoExtra = 'Plan operativo';

    protected function camposExtra(): array
    {
        return [
            'tipo_plan' => ['label' => 'Tipo de plan', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Ruta' => 'Ruta', 'Turno' => 'Turno', 'Mantenimiento' => 'Mantenimiento', 'Despacho' => 'Despacho']],
            'fecha_inicio' => ['label' => 'Fecha de inicio', 'tipo' => 'date', 'requerido' => true],
            'fecha_fin' => ['label' => 'Fecha de fin', 'tipo' => 'date', 'requerido' => true],
            'responsable' => ['label' => 'Responsable', 'tipo' => 'text', 'requerido' => true, 'max' => 80],
            'unidades_asignadas' => ['label' => 'Unidades asignadas', 'tipo' => 'number', 'min' => 0, 'max' => 500],
            'avance_pct' => ['label' => 'Avance (%)', 'tipo' => 'number', 'requerido' => true, 'min' => 0, 'max' => 100],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_plan', 'fecha_inicio', 'fecha_fin', 'avance_pct'];
    }

    protected function reglasBase(array $datos): array
    {
        if (!empty($datos['fecha_inicio']) && !empty($datos['fecha_fin']) && $datos['fecha_fin'] < $datos['fecha_inicio']) {
            return [$datos, ['La fecha de fin no puede ser anterior a la fecha de inicio.']];
        }

        return [$datos, []];
    }
}
