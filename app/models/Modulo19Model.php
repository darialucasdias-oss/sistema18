<?php
declare(strict_types=1);

/**
 * Modelo del Módulo 19: Trazabilidad QR & Validación Criptográfica.
 * Tablas: tbl_18_m19_base (con campos propios), tbl_18_m19_config, rel_18_m19_entidad.
 */
final class Modulo19Model extends ModuloModel
{
    protected int $numero = 19;
    protected string $grupoExtra = 'Código y validación';

    protected function camposExtra(): array
    {
        return [
            'codigo_qr' => ['label' => 'Contenido del código QR', 'tipo' => 'text', 'requerido' => true, 'max' => 200],
            'tipo_objeto' => ['label' => 'Objeto trazado', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Carga' => 'Carga', 'Unidad' => 'Unidad', 'Documento' => 'Documento', 'Guía' => 'Guía']],
            'algoritmo_hash' => ['label' => 'Algoritmo de hash', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['SHA-256' => 'SHA-256', 'SHA-512' => 'SHA-512']],
            'fecha_generacion' => ['label' => 'Fecha de generación', 'tipo' => 'date', 'requerido' => true],
            'hash_validacion' => ['label' => 'Hash de validación', 'tipo' => 'text', 'auto' => 'calculado'],
            'validado' => ['label' => 'Validado', 'tipo' => 'select', 'requerido' => true, 'opciones' => ['Sí' => 'Sí', 'No' => 'No'], 'colores' => ['Sí' => 'activo', 'No' => 'pendiente']],
        ];
    }

    protected function columnasExtra(): array
    {
        return ['codigo_qr', 'tipo_objeto', 'algoritmo_hash', 'validado'];
    }

    protected function reglasBase(array $datos): array
    {
        $algoritmo = ($datos['algoritmo_hash'] ?? 'SHA-256') === 'SHA-512' ? 'sha512' : 'sha256';
        $datos['hash_validacion'] = hash(
            $algoritmo,
            ($datos['codigo_qr'] ?? '') . '|' . ($datos['codigo'] ?? '') . '|' . ($datos['fecha_generacion'] ?? '')
        );

        return [$datos, []];
    }
}
