<?php
declare(strict_types=1);

/** Reportes PDF: cada reporte indica las fuentes según su propósito. */
return [
    1 => ['nombre' => 'Consolidado Ejecutivo Diario', 'modulos' => range(1, 20)],
    2 => ['nombre' => 'Trazabilidad y Auditoría Operativa', 'modulos' => [6, 19]],
    3 => ['nombre' => 'Balance Físico e Inventario Kardex', 'modulos' => [4]],
    4 => ['nombre' => 'Control HSEQ, Alertas e Incidencias', 'modulos' => [9]],
    5 => ['nombre' => 'Certificado de Cumplimiento y Calidad', 'modulos' => [9, 14]],
    6 => ['nombre' => 'Estado Financiero y Costeo Analítico', 'modulos' => [10, 16]],
    7 => ['nombre' => 'Monitoreo IoT y Rendimiento de Equipos', 'modulos' => [3, 8, 13]],
    8 => ['nombre' => 'Resumen de Despacho y Movimientos', 'modulos' => [2, 4, 7]],
    9 => ['nombre' => 'Liquidación de Tasas, Comisiones y Servicios', 'modulos' => [10, 11, 16]],
    10 => ['nombre' => 'Resumen Consolidado de KPI y Analytics', 'modulos' => [20]],
];
