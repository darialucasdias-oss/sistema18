<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 19: Trazabilidad QR & Validación Criptográfica.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo19Controller extends ModuloController
{
    protected int $numero = 19;
    protected string $vista = 'modulos/m19_trazabilidad';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo19Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Códigos QR', count($registros)],
            ['Validados', $this->contar($registros, 'validado', 'Sí')],
            ['Pendientes de validar', $this->contar($registros, 'validado', 'No')],
        ];
    }
}
