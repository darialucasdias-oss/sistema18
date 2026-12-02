# SISTEMA 18 · Fleet Management & Heavy Freight ERP (MVC)

Arquitectura Modelo–Vista–Controlador en PHP 8.3 + Supabase.

```
index.php                      Front controller (enrutador)
config/                        config.php (credenciales, autocarga), helpers.php, modulos.php, reportes.php
core/                          Supabase, Model, Controller, View, Csrf
app/models/                    ModuloModel + Modulo01Model … Modulo20Model, ReporteModel
app/controllers/               ModuloController + Modulo01Controller … Modulo20Controller, Reporte, Inicio
app/views/                     layouts/main, inicio/, modulos/m01_core … m20_analytics + _crud, reportes/
assets/                        css, js, img
database/schema.sql            Tablas config y rel de los 20 módulos
database/campos_modulos.sql    Columnas propias de cada módulo en su tabla base
```

## Cada módulo (1–20) tiene Modelo, Vista y Controlador
Y gestiona las tres tablas de la especificación (pestañas Registros base / Configuración / Asignaciones):
`tbl_18_m{n}_base`, `tbl_18_m{n}_config`, `rel_18_m{n}_entidad`.

## Puesta en marcha
1. Ejecuta `database/schema.sql` y luego `database/campos_modulos.sql` en el SQL Editor de Supabase.
2. `php -S localhost:8000` dentro de esta carpeta y abre http://localhost:8000
3. Para publicar, configura `SUPABASE_URL` y `SUPABASE_SECRET_KEY` en las variables privadas del servidor. No guardes la clave secreta en GitHub.

Al abrir la web, crea una cuenta o inicia sesión con usuario/correo y contraseña. Las cuentas nuevas se registran como operador; las contraseñas se guardan con hash.

Los 10 reportes declaran sus módulos de origen en `config/reportes.php`; el reporte consolidado toma información de los 20 módulos y los demás consultan los módulos relacionados con su tema.

Rutas: `?ruta=modulos`, `?ruta=modulo&n=1&tab=base|config|rel`, `?ruta=reportes`, `?ruta=reporte&n=1`.

## Publicación en Internet

GitHub guarda el código; para ejecutar PHP puedes conectar este repositorio a un servicio Docker como Render. El `Dockerfile` de esta carpeta instala PHP 8.3, Apache y `mbstring`, y escucha en el puerto 10000. En Render configura `SUPABASE_URL` y `SUPABASE_SECRET_KEY` como variables de entorno.

Antes de publicar, configura `SUPABASE_SECRET_KEY` en el servidor y ejecuta `database/politicas_rls.sql` para cerrar el acceso directo de usuarios anónimos y autenticados. La clave secreta sólo debe quedar en la configuración privada del servidor.

## Novedades de la versión 1.2.0
- **Panel de control** (`?ruta=panel`): indicadores, gráfico de barras y dona con el total de registros por módulo (CSS puro, sin librerías; datos en caché de sesión 2 min).
- **Tablas de los módulos**: ordenar por columna, filtrar al escribir, paginación (10/25/50/100) y exportar a CSV (Excel). Todo se hace en el navegador y no cambia el MVC.
- **Menú lateral**: botón ☰ para compactarlo (se recuerda la preferencia) y menú deslizable en celulares.
- **Avisos y confirmaciones**: notificaciones tipo toast y ventana de confirmación al eliminar (si JavaScript falla, se usa el `confirm()` normal).

## Novedades de la versión 1.3.0
- **Usuarios del sistema** (`?ruta=usuarios`): alta, edición y baja sobre `tbl_18_usuarios` (usuario, nombre, correo, rol, estatus y contraseña). La contraseña se guarda cifrada (`password_hash` de PHP) y nunca se muestra. Estos usuarios llenan la lista «Usuario asignado» de la pestaña Asignaciones de los 20 módulos.
- Si un usuario ya tiene asignaciones no se puede eliminar (restricción de la base de datos): márcalo como Inactivo.

## Novedades de la versión 1.4.0
- **Rediseño con el estilo de la portada**: cabeceras con la foto del camión, etiqueta celeste, línea naranja, botones naranjas, formularios más amplios, pestañas y tablas nuevas. Todo vive en la sección 6 de `assets/css/style.css`.
- **Diagnóstico** (`?ruta=diagnostico`): muestra qué responde Supabase en `tbl_18_usuarios`, `tbl_18_m1_base` y `rel_18_m1_entidad`, y explica por qué la lista «Usuario asignado» puede salir vacía. Muestra también la versión instalada.
- `database/politicas_rls.sql`: políticas de acceso para Supabase (úsalo solo si el diagnóstico indica bloqueo por RLS). Son permisivas: restríngelas antes de producción.
- La versión del sistema se define una sola vez en `APP_VERSION` (`config/config.php`).
