<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 18: Impresión Térmica ESC/POS & Vouchers.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo18Controller extends ModuloController
{
    protected int $numero = 18;
    protected string $vista = 'modulos/m18_impresion';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo18Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Impresoras', count($registros)],
            ['Conectadas por red', $this->contar($registros, 'tipo_conexion', 'Red')],
            ['Papel de 80 mm', $this->contar($registros, 'ancho_papel', '80 mm')],
        ];
    }
}
