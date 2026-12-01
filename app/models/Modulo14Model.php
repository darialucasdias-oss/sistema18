<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 14: Gestión Documental & Expedientes Digitales.
 * Tablas: tbl_18_m14_base (con campos propios), tbl_18_m14_config, rel_18_m14_entidad.
 */
final class Modulo14Model extends ModuloModel
{
    protected int $numero = 14;
    protected string $grupoExtra = 'Datos del documento';

    protected function camposExtra(): array
    {
        return [
            'tipo_documento' => ['label' => 'Tipo de documento', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Licencia de conducir' => 'Licencia de conducir', 'SOAT' => 'SOAT', 'Revisión técnica' => 'Revisión técnica', 'Tarjeta de propiedad' => 'Tarjeta de propiedad', 'Contrato' => 'Contrato', 'Póliza' => 'Póliza']],
            'numero_documento' => ['label' => 'Número del documento', 'tipo' => 'text', 'requerido' => true, 'max' => 60],
            'titular' => ['label' => 'Titular', 'tipo' => 'text', 'requerido' => true, 'max' => 120],
            'entidad_emisora' => ['label' => 'Entidad emisora', 'tipo' => 'text', 'max' => 100],
            'fecha_emision' => ['label' => 'Fecha de emisión', 'tipo' => 'date'],
            'fecha_vencimiento' => ['label' => 'Fecha de vencimiento', 'tipo' => 'date', 'requerido' => true],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['tipo_documento', 'numero_documento', 'titular', 'fecha_vencimiento'];
    }

    protected function reglasBase(array $datos): array
    {
        if (!empty($datos['fecha_emision']) && !empty($datos['fecha_vencimiento']) && $datos['fecha_vencimiento'] < $datos['fecha_emision']) {
            return [$datos, ['La fecha de vencimiento no puede ser anterior a la de emisión.']];
        }

        return [$datos, []];
    }
}
