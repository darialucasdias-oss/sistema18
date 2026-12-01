<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 13: Integración de Sensores IoT & Dispositivos.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo13Controller extends ModuloController
{
    protected int $numero = 13;
    protected string $vista = 'modulos/m13_sensores';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo13Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Dispositivos', count($registros)],
            ['Batería baja (< 20 %)', $this->contarSi($registros, static fn($r) => isset($r['nivel_bateria']) && (int)$r['nivel_bateria'] < 20)],
            ['Sensores GPS', $this->contar($registros, 'tipo_sensor', 'GPS')],
        ];
    }
}
