<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 12: CRM, Venta & Atención a Clientes.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo12Controller extends ModuloController
{
    protected int $numero = 12;
    protected string $vista = 'modulos/m12_clientes';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo12Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Clientes y prospectos', count($registros)],
            ['Clientes activos', $this->contar($registros, 'etapa', 'Cliente activo')],
            ['Crédito otorgado', $this->formato($this->sumar($registros, 'limite_credito'))],
        ];
    }
}
