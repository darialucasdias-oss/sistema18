<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 6: Auditoría & Trazabilidad Transaccional.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo06Controller extends ModuloController
{
    protected int $numero = 6;
    protected string $vista = 'modulos/m06_auditoria';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo06Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Eventos registrados', count($registros)],
            ['Críticos', $this->contar($registros, 'severidad', 'Crítica')],
            ['Errores', $this->contar($registros, 'evento', 'Error')],
        ];
    }
}
