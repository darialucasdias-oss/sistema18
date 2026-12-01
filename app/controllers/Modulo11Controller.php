<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 11: Gestión de Proveedores & Compras.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo11Controller extends ModuloController
{
    protected int $numero = 11;
    protected string $vista = 'modulos/m11_proveedores';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo11Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Proveedores', count($registros)],
            ['Calificación promedio', $this->formato($this->promedio($registros, 'calificacion'))],
            ['Con crédito', $this->contarSi($registros, static fn($r) => ($r['condicion_pago'] ?? 'Contado') !== 'Contado')],
        ];
    }
}
