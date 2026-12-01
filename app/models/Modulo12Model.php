<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 12: CRM, Venta & Atención a Clientes.
 * Tablas: tbl_18_m12_base (con campos propios), tbl_18_m12_config, rel_18_m12_entidad.
 */
final class Modulo12Model extends ModuloModel
{
    protected int $numero = 12;
    protected string $grupoExtra = 'Ficha del cliente';

    protected function camposExtra(): array
    {
        return [
            'documento' => ['label' => 'RUC o DNI', 'tipo' => 'text', 'requerido' => true, 'max' => 11],
            'nombre_cliente' => ['label' => 'Nombre o razón social', 'tipo' => 'text', 'requerido' => true, 'max' => 150],
            'tipo_cliente' => ['label' => 'Tipo de cliente', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Corporativo' => 'Corporativo', 'Pyme' => 'Pyme', 'Persona natural' => 'Persona natural']],
            'etapa' => ['label' => 'Etapa comercial', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Prospecto' => 'Prospecto', 'Negociación' => 'Negociación', 'Cliente activo' => 'Cliente activo', 'Inactivo' => 'Inactivo'], 'colores' => ['Prospecto' => 'pendiente', 'Negociación' => 'pendiente', 'Cliente activo' => 'activo', 'Inactivo' => 'inactivo']],
            'telefono' => ['label' => 'Teléfono', 'tipo' => 'text', 'max' => 20],
            'correo' => ['label' => 'Correo electrónico', 'tipo' => 'text', 'max' => 120],
            'limite_credito' => ['label' => 'Límite de crédito', 'tipo' => 'decimal', 'min' => 0],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['documento', 'nombre_cliente', 'etapa', 'limite_credito'];
    }

    protected function reglasBase(array $datos): array
    {
        if (!empty($datos['documento']) && !preg_match('/^(\d{8}|\d{11})$/', (string)$datos['documento'])) {
            return [$datos, ['El documento debe ser un DNI (8 dígitos) o un RUC (11 dígitos).']];
        }

        if (!empty($datos['correo']) && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            return [$datos, ['El correo electrónico no es válido.']];
        }

        return [$datos, []];
    }
}
