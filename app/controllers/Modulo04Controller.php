<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 4: Logística, Kardex & Inventarios.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo04Controller extends ModuloController
{
    protected int $numero = 4;
    protected string $vista = 'modulos/m04_logistica';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo04Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Artículos', count($registros)],
            ['Stock bajo', $this->contarSi($registros, static fn($r) => isset($r['stock_actual'], $r['stock_minimo']) && (int)$r['stock_actual'] <= (int)$r['stock_minimo'])],
            ['Valor del inventario', $this->formato(array_sum(array_map(static fn($r) => (float)($r['stock_actual'] ?? 0) * (float)($r['costo_unitario'] ?? 0), $registros)))],
        ];
    }
}
