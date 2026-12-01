<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 17: Generación de Reportes PDF Administrativos.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo17Controller extends ModuloController
{
    protected int $numero = 17;
    protected string $vista = 'modulos/m17_reportes';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo17Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Reportes configurados', count($registros)],
            ['Automáticos', $this->contarSi($registros, static fn($r) => ($r['tipo_reporte'] ?? '') !== 'Bajo demanda')],
            ['En formato PDF', $this->contar($registros, 'formato', 'PDF')],
        ];
    }
}
