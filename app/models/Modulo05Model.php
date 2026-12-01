<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 5: Gestión de Usuarios & Control de Accesos.
 * Tablas: tbl_18_m5_base (con campos propios), tbl_18_m5_config, rel_18_m5_entidad.
 */
final class Modulo05Model extends ModuloModel
{
    protected int $numero = 5;
    protected string $grupoExtra = 'Perfil de acceso';

    protected function camposExtra(): array
    {
        return [
            'rol_asignado' => ['label' => 'Rol asignado', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Administrador' => 'Administrador', 'Supervisor' => 'Supervisor', 'Operador' => 'Operador', 'Conductor' => 'Conductor', 'Solo lectura' => 'Solo lectura']],
            'area' => ['label' => 'Área', 'tipo' => 'text', 'requerido' => true, 'max' => 80],
            'correo' => ['label' => 'Correo electrónico', 'tipo' => 'text', 'max' => 120],
            'requiere_2fa' => ['label' => 'Verificación en dos pasos', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Sí' => 'Sí', 'No' => 'No'], 'colores' => ['Sí' => 'activo', 'No' => 'inactivo']],
            'ultimo_acceso' => ['label' => 'Último acceso', 'tipo' => 'date'],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['rol_asignado', 'area', 'requiere_2fa'];
    }

    protected function reglasBase(array $datos): array
    {
        if (!empty($datos['correo']) && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            return [$datos, ['El correo electrónico no es válido.']];
        }

        return [$datos, []];
    }
}
