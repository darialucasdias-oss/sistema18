<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 1: Core & Configuración Central.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo01Controller extends ModuloController
{
    protected int $numero = 1;
    protected string $vista = 'modulos/m01_core';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo01Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Total de registros', count($registros)],
            ['Catálogos', $this->contar($registros, 'categoria', 'Catálogo')],
            ['Acceso restringido', $this->contar($registros, 'nivel_acceso', 'Restringido')],
        ];
    }
}
