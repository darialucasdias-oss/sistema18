<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 10: Finanzas Operativas & Costeo Analítico.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo10Controller extends ModuloController
{
    protected int $numero = 10;
    protected string $vista = 'modulos/m10_finanzas';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo10Model();
    }

    protected function resumenBase(array $registros): array
    {
        $soles = array_filter($registros, static fn($r) => ($r['moneda'] ?? '') === 'PEN');
        $dolares = array_filter($registros, static fn($r) => ($r['moneda'] ?? '') === 'USD');

        return [
            ['Movimientos', count($registros)],
            ['Total en soles (PEN)', $this->formato($this->sumar($soles, 'monto'))],
            ['Total en dólares (USD)', $this->formato($this->sumar($dolares, 'monto'))],
        ];
    }
}
