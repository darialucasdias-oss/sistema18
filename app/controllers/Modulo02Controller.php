<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 2: Operaciones & Procesos de Negocio.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo02Controller extends ModuloController
{
    protected int $numero = 2;
    protected string $vista = 'modulos/m02_operaciones';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo02Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Operaciones', count($registros)],
            ['Urgentes', $this->contar($registros, 'prioridad', 'Urgente')],
            ['Carga total (t)', $this->formato($this->sumar($registros, 'peso_toneladas'))],
        ];
    }
}
