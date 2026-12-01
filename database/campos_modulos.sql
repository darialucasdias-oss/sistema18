-- SISTEMA 18 · Campos propios de cada módulo (tabla base)
-- Idempotente: sólo agrega columnas que no existan. No borra datos.

-- Módulo 1: Core & Configuración Central
alter table public.tbl_18_m1_base
    add column if not exists categoria text,
    add column if not exists nivel_acceso text,
    add column if not exists orden integer,
    add column if not exists observaciones text;

-- Módulo 2: Operaciones & Procesos de Negocio
alter table public.tbl_18_m2_base
    add column if not exists tipo_operacion text,
    add column if not exists origen text,
    add column if not exists destino text,
    add column if not exists fecha_programada date,
    add column if not exists prioridad text,
    add column if not exists peso_toneladas numeric(14,2);

-- Módulo 3: Telemetría & Monitoreo en Tiempo Real
alter table public.tbl_18_m3_base
    add column if not exists placa text,
    add column if not exists latitud numeric(14,6),
    add column if not exists longitud numeric(14,6),
    add column if not exists velocidad_kmh integer,
    add column if not exists nivel_combustible integer,
    add column if not exists estado_motor text;

-- Módulo 4: Logística, Kardex & Inventarios
alter table public.tbl_18_m4_base
    add column if not exists sku text,
    add column if not exists categoria text,
    add column if not exists unidad_medida text,
    add column if not exists stock_actual integer,
    add column if not exists stock_minimo integer,
    add column if not exists costo_unitario numeric(14,2),
    add column if not exists ubicacion_almacen text;

-- Módulo 5: Gestión de Usuarios & Control de Accesos
alter table public.tbl_18_m5_base
    add column if not exists rol_asignado text,
    add column if not exists area text,
    add column if not exists correo text,
    add column if not exists requiere_2fa text,
    add column if not exists ultimo_acceso date;

-- Módulo 6: Auditoría & Trazabilidad Transaccional
alter table public.tbl_18_m6_base
    add column if not exists evento text,
    add column if not exists entidad_afectada text,
    add column if not exists usuario_responsable text,
    add column if not exists ip_origen text,
    add column if not exists fecha_evento date,
    add column if not exists severidad text;

-- Módulo 7: Planificación & Programación Operativa
alter table public.tbl_18_m7_base
    add column if not exists tipo_plan text,
    add column if not exists fecha_inicio date,
    add column if not exists fecha_fin date,
    add column if not exists responsable text,
    add column if not exists unidades_asignadas integer,
    add column if not exists avance_pct integer;

-- Módulo 8: Mantenimiento Preventivo & Correctivo
alter table public.tbl_18_m8_base
    add column if not exists placa_unidad text,
    add column if not exists tipo_mantenimiento text,
    add column if not exists fecha_programada date,
    add column if not exists kilometraje integer,
    add column if not exists costo_estimado numeric(14,2),
    add column if not exists taller text,
    add column if not exists prioridad text;

-- Módulo 9: Calidad, Inocuidad & Seguridad HSEQ
alter table public.tbl_18_m9_base
    add column if not exists tipo_evento text,
    add column if not exists severidad text,
    add column if not exists fecha_evento date,
    add column if not exists area text,
    add column if not exists responsable text,
    add column if not exists acciones_correctivas text;

-- Módulo 10: Finanzas Operativas & Costeo Analítico
alter table public.tbl_18_m10_base
    add column if not exists concepto text,
    add column if not exists monto numeric(14,2),
    add column if not exists moneda text,
    add column if not exists centro_costo text,
    add column if not exists fecha_registro date,
    add column if not exists comprobante text;

-- Módulo 11: Gestión de Proveedores & Compras
alter table public.tbl_18_m11_base
    add column if not exists ruc text,
    add column if not exists razon_social text,
    add column if not exists contacto text,
    add column if not exists telefono text,
    add column if not exists categoria text,
    add column if not exists condicion_pago text,
    add column if not exists calificacion integer;

-- Módulo 12: CRM, Venta & Atención a Clientes
alter table public.tbl_18_m12_base
    add column if not exists documento text,
    add column if not exists nombre_cliente text,
    add column if not exists tipo_cliente text,
    add column if not exists etapa text,
    add column if not exists telefono text,
    add column if not exists correo text,
    add column if not exists limite_credito numeric(14,2);

-- Módulo 13: Integración de Sensores IoT & Dispositivos
alter table public.tbl_18_m13_base
    add column if not exists tipo_sensor text,
    add column if not exists numero_serie text,
    add column if not exists marca text,
    add column if not exists placa_unidad text,
    add column if not exists intervalo_seg integer,
    add column if not exists fecha_instalacion date,
    add column if not exists nivel_bateria integer;

-- Módulo 14: Gestión Documental & Expedientes Digitales
alter table public.tbl_18_m14_base
    add column if not exists tipo_documento text,
    add column if not exists numero_documento text,
    add column if not exists titular text,
    add column if not exists entidad_emisora text,
    add column if not exists fecha_emision date,
    add column if not exists fecha_vencimiento date;

-- Módulo 15: Automatización de Flujos de Trabajo
alter table public.tbl_18_m15_base
    add column if not exists evento_disparador text,
    add column if not exists accion text,
    add column if not exists frecuencia text,
    add column if not exists condicion text,
    add column if not exists ultima_ejecucion date;

-- Módulo 16: Facturación Electrónica & Impuestos
alter table public.tbl_18_m16_base
    add column if not exists tipo_comprobante text,
    add column if not exists serie text,
    add column if not exists numero_comprobante text,
    add column if not exists fecha_emision date,
    add column if not exists subtotal numeric(14,2),
    add column if not exists igv numeric(14,2),
    add column if not exists total numeric(14,2),
    add column if not exists estado_sunat text;

-- Módulo 17: Generación de Reportes PDF Administrativos
alter table public.tbl_18_m17_base
    add column if not exists tipo_reporte text,
    add column if not exists formato text,
    add column if not exists destinatarios text,
    add column if not exists responsable text,
    add column if not exists ultima_generacion date;

-- Módulo 18: Impresión Térmica ESC/POS & Vouchers
alter table public.tbl_18_m18_base
    add column if not exists nombre_impresora text,
    add column if not exists tipo_conexion text,
    add column if not exists direccion_ip text,
    add column if not exists ancho_papel text,
    add column if not exists plantilla text,
    add column if not exists copias integer;

-- Módulo 19: Trazabilidad QR & Validación Criptográfica
alter table public.tbl_18_m19_base
    add column if not exists codigo_qr text,
    add column if not exists tipo_objeto text,
    add column if not exists algoritmo_hash text,
    add column if not exists fecha_generacion date,
    add column if not exists hash_validacion text,
    add column if not exists validado text;

-- Módulo 20: Analytics, Dashboards & Exportación
alter table public.tbl_18_m20_base
    add column if not exists nombre_indicador text,
    add column if not exists tipo_grafico text,
    add column if not exists fuente_modulo integer,
    add column if not exists meta numeric(14,2),
    add column if not exists valor_actual numeric(14,2),
    add column if not exists frecuencia text,
    add column if not exists formato_exportacion text;

notify pgrst, 'reload schema';
