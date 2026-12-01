<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 1: Core & Configuración Central.
 * Tablas: tbl_18_m1_base (con campos propios), tbl_18_m1_config, rel_18_m1_entidad.
 */
final class Modulo01Model extends ModuloModel
{
    protected int $numero = 1;
    protected string $grupoExtra = 'Parámetro del núcleo';

    protected function camposExtra(): array
    {
        return [
            'categoria' => ['label' => 'Categoría', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Parámetro global' => 'Parámetro global', 'Catálogo' => 'Catálogo', 'Seguridad' => 'Seguridad', 'Interfaz' => 'Interfaz']],
            'nivel_acceso' => ['label' => 'Nivel de acceso', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Público' => 'Público', 'Interno' => 'Interno', 'Restringido' => 'Restringido'], 'colores' => ['Público' => 'activo', 'Interno' => 'pendiente', 'Restringido' => 'inactivo']],
            'orden' => ['label' => 'Orden de aparición', 'tipo' => 'number', 'min' => 0, 'max' => 9999],
            'observaciones' => ['label' => 'Observaciones', 'tipo' => 'text', 'max' => 255],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['categoria', 'nivel_acceso', 'orden'];
    }
}
