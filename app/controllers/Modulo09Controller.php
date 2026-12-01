<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 9: Calidad, Inocuidad & Seguridad HSEQ.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo09Controller extends ModuloController
{
    protected int $numero = 9;
    protected string $vista = 'modulos/m09_hseq';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo09Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Eventos HSEQ', count($registros)],
            ['Graves o críticos', $this->contarSi($registros, static fn($r) => in_array($r['severidad'] ?? '', ['Grave', 'Crítica'], true))],
            ['Accidentes', $this->contar($registros, 'tipo_evento', 'Accidente')],
        ];
    }
}
