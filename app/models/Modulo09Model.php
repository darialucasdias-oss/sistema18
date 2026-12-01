<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 9: Calidad, Inocuidad & Seguridad HSEQ.
 * Tablas: tbl_18_m9_base (con campos propios), tbl_18_m9_config, rel_18_m9_entidad.
 */
final class Modulo09Model extends ModuloModel
{
    protected int $numero = 9;
    protected string $grupoExtra = 'Evento HSEQ';

    protected function camposExtra(): array
    {
        return [
            'tipo_evento' => ['label' => 'Tipo de evento', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Incidente' => 'Incidente', 'Accidente' => 'Accidente', 'Inspección' => 'Inspección', 'No conformidad' => 'No conformidad', 'Capacitación' => 'Capacitación']],
            'severidad' => ['label' => 'Severidad', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Leve' => 'Leve', 'Moderada' => 'Moderada', 'Grave' => 'Grave', 'Crítica' => 'Crítica'], 'colores' => ['Leve' => 'activo', 'Moderada' => 'pendiente', 'Grave' => 'inactivo', 'Crítica' => 'inactivo']],
            'fecha_evento' => ['label' => 'Fecha del evento', 'tipo' => 'date', 'requerido' => true],
            'area' => ['label' => 'Área', 'tipo' => 'text', 'requerido' => true, 'max' => 80],
            'responsable' => ['label' => 'Responsable', 'tipo' => 'text', 'max' => 80],
            'acciones_correctivas' => ['label' => 'Acciones correctivas', 'tipo' => 'text', 'max' => 255],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_evento', 'severidad', 'fecha_evento', 'area'];
    }

    protected function reglasBase(array $datos): array
    {
        if (in_array($datos['severidad'] ?? '', ['Grave', 'Crítica'], true) && empty($datos['acciones_correctivas'])) {
            return [$datos, ['Un evento grave o crítico requiere indicar las acciones correctivas.']];
        }

        return [$datos, []];
    }
}
