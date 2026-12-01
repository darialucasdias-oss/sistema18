<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 6: Auditoría & Trazabilidad Transaccional.
 * Tablas: tbl_18_m6_base (con campos propios), tbl_18_m6_config, rel_18_m6_entidad.
 */
final class Modulo06Model extends ModuloModel
{
    protected int $numero = 6;
    protected string $grupoExtra = 'Evento auditado';

    protected function camposExtra(): array
    {
        return [
            'evento' => ['label' => 'Tipo de evento', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Creación' => 'Creación', 'Modificación' => 'Modificación', 'Eliminación' => 'Eliminación', 'Acceso' => 'Acceso', 'Error' => 'Error']],
            'entidad_afectada' => ['label' => 'Entidad afectada', 'tipo' => 'text', 'requerido' => true, 'max' => 100],
            'usuario_responsable' => ['label' => 'Usuario responsable', 'tipo' => 'text', 'requerido' => true, 'max' => 80],
            'ip_origen' => ['label' => 'IP de origen', 'tipo' => 'text', 'max' => 45],
            'fecha_evento' => ['label' => 'Fecha del evento', 'tipo' => 'date', 'requerido' => true],
            'severidad' => ['label' => 'Severidad', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Informativa' => 'Informativa', 'Advertencia' => 'Advertencia', 'Crítica' => 'Crítica'], 'colores' => ['Informativa' => 'activo', 'Advertencia' => 'pendiente', 'Crítica' => 'inactivo']],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['evento', 'entidad_afectada', 'usuario_responsable', 'severidad'];
    }

    protected function reglasBase(array $datos): array
    {
        if (!empty($datos['ip_origen']) && !filter_var($datos['ip_origen'], FILTER_VALIDATE_IP)) {
            return [$datos, ['La IP de origen no es una dirección válida.']];
        }

        return [$datos, []];
    }
}
