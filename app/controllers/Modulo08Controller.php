<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 8: Mantenimiento Preventivo & Correctivo.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo08Controller extends ModuloController
{
    protected int $numero = 8;
    protected string $vista = 'modulos/m08_mantenimiento';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo08Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Órdenes de mantenimiento', count($registros)],
            ['Correctivos', $this->contar($registros, 'tipo_mantenimiento', 'Correctivo')],
            ['Costo estimado total', $this->formato($this->sumar($registros, 'costo_estimado'))],
        ];
    }
}
