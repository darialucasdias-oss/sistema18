<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 16: Facturación Electrónica & Impuestos.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo16Controller extends ModuloController
{
    protected int $numero = 16;
    protected string $vista = 'modulos/m16_facturacion';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo16Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Comprobantes', count($registros)],
            ['Total facturado', $this->formato($this->sumar($registros, 'total'))],
            ['Pendientes en SUNAT', $this->contar($registros, 'estado_sunat', 'Pendiente')],
        ];
    }
}
