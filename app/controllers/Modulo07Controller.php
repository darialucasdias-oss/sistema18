<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 7: Planificación & Programación Operativa.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo07Controller extends ModuloController
{
    protected int $numero = 7;
    protected string $vista = 'modulos/m07_planificacion';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo07Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Planes', count($registros)],
            ['Avance promedio (%)', $this->formato($this->promedio($registros, 'avance_pct'))],
            ['Vencidos', $this->contarSi($registros, static fn($r) => !empty($r['fecha_fin']) && substr((string)$r['fecha_fin'], 0, 10) < date('Y-m-d') && (int)($r['avance_pct'] ?? 0) < 100)],
        ];
    }
}
