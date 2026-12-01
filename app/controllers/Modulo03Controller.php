<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 3: Telemetría & Monitoreo en Tiempo Real.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo03Controller extends ModuloController
{
    protected int $numero = 3;
    protected string $vista = 'modulos/m03_telemetria';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo03Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Unidades monitoreadas', $this->distintos($registros, 'placa')],
            ['Motores encendidos', $this->contar($registros, 'estado_motor', 'Encendido')],
            ['Combustible bajo (< 20 %)', $this->contarSi($registros, static fn($r) => isset($r['nivel_combustible']) && (int)$r['nivel_combustible'] < 20)],
        ];
    }
}
