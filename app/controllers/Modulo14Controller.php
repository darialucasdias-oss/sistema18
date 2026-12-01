<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 14: Gestión Documental & Expedientes Digitales.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo14Controller extends ModuloController
{
    protected int $numero = 14;
    protected string $vista = 'modulos/m14_documentos';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo14Model();
    }

    protected function resumenBase(array $registros): array
    {
        $hoy = date('Y-m-d');
        $limite = date('Y-m-d', strtotime('+30 days'));

        return [
            ['Documentos', count($registros)],
            ['Vencidos', $this->contarSi($registros, static fn($r) => !empty($r['fecha_vencimiento']) && substr((string)$r['fecha_vencimiento'], 0, 10) < $hoy)],
            ['Vencen en 30 días', $this->contarSi($registros, static fn($r) => !empty($r['fecha_vencimiento']) && substr((string)$r['fecha_vencimiento'], 0, 10) >= $hoy && substr((string)$r['fecha_vencimiento'], 0, 10) <= $limite)],
        ];
    }
}
