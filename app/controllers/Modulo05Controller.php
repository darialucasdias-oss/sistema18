<?php
declare(strict_types=1);

/**
 * Controlador del Módulo 5: Gestión de Usuarios & Control de Accesos.
 * Además del CRUD común define los indicadores propios del módulo.
 */
final class Modulo05Controller extends ModuloController
{
    protected int $numero = 5;
    protected string $vista = 'modulos/m05_usuarios';

    protected function crearModelo(): ModuloModel
    {
        return new Modulo05Model();
    }

    protected function resumenBase(array $registros): array
    {
        return [
            ['Perfiles de acceso', count($registros)],
            ['Administradores', $this->contar($registros, 'rol_asignado', 'Administrador')],
            ['Con verificación en 2 pasos', $this->contar($registros, 'requiere_2fa', 'Sí')],
        ];
    }
}
