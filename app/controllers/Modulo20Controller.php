<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 20: Analytics, Dashboards & Exportación.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo20Controller extends ModuloController
{
    protected int $numero = 20;
    protected string $vista = 'modulos/m20_analytics';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo20Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Indicadores', count($registros)],
            ['Metas cumplidas', $this->contarSi($registros, static fn($r) => isset($r['meta'], $r['valor_actual']) && (float)$r['meta'] > 0 && (float)$r['valor_actual'] >= (float)$r['meta'])],
            ['Con meta definida', $this->contarSi($registros, static fn($r) => isset($r['meta']) && (float)$r['meta'] > 0)],
        ];
    }
}
