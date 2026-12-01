<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 15: Automatización de Flujos de Trabajo.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo15Controller extends ModuloController
{
    protected int $numero = 15;
    protected string $vista = 'modulos/m15_automatizacion';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo15Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Flujos definidos', count($registros)],
            ['Inmediatos', $this->contar($registros, 'frecuencia', 'Inmediata')],
            ['Ya ejecutados', $this->contarSi($registros, static fn($r) => !empty($r['ultima_ejecucion']))],
        ];
    }
}
