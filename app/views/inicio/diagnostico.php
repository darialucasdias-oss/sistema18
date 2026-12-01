<?php
/**
 * Diagnóstico de conexión con Supabase.
 * Variable: $pruebas = [['tabla', 'error', 'mensaje', 'filas'], ...].
 */
$usuarios = $pruebas[0] ?? ['error' => true, 'mensaje' => '', 'filas' => []];
$msg = strtolower((string)$usuarios['mensaje']);

if ($usuarios['error'] && (str_contains($msg, 'row-level security') || str_contains($msg, 'permission denied'))) {
    $veredicto = ['malo', 'Supabase bloquea la lectura de tbl_18_usuarios.', 'Falta una política de lectura (RLS). Ejecuta database/politicas_rls.sql en el SQL Editor de Supabase.'];
} elseif ($usuarios['error'] && (str_contains($msg, 'does not exist') || str_contains($msg, 'could not find'))) {
    $veredicto = ['malo', 'La tabla tbl_18_usuarios no existe o no tiene esas columnas.', 'Revisa que la tabla se llame exactamente tbl_18_usuarios y tenga: id, usuario, nombre, email, rol, estatus, created_at.'];
} elseif ($usuarios['error']) {
    $veredicto = ['malo', 'No se pudo consultar tbl_18_usuarios.', 'Mensaje de Supabase: ' . $usuarios['mensaje']];
} elseif (!$usuarios['filas']) {
    $veredicto = ['alerta', 'Supabase responde bien, pero devuelve 0 usuarios.', 'Hay dos causas posibles: (1) el usuario se creó en otro lugar (por ejemplo, Authentication de Supabase) y no en tbl_18_usuarios; (2) la tabla tiene RLS activado sin política de lectura, y por eso llega vacía sin error. Crea el usuario desde «Usuarios» de este sistema y, si sigue en 0, ejecuta database/politicas_rls.sql.'];
} else {
    $veredicto = ['bueno', 'Todo bien: hay ' . count($usuarios['filas']) . ' usuario(s) legibles en tbl_18_usuarios.', 'Deben aparecer en «Usuario asignado». Si no aparecen, tu navegador tiene la página en caché (Ctrl + F5) o estás abriendo otra copia del sistema: compara la versión del menú lateral con la de abajo.'];
}
?>
<div class="crud-modulo">

<section class="crud-cabecera">
    <span class="hero-etiqueta">HERRAMIENTAS</span>
    <h2>Diagnóstico de conexión</h2>
    <p>Comprueba qué responde Supabase para las tablas que llenan la lista «Usuario asignado».</p>
    <div class="crud-chips"><span>Versión del sistema: <?= e(APP_VERSION) ?></span></div>
</section>

<div class="diag-veredicto diag-<?= e($veredicto[0]) ?>">
    <strong><?= e($veredicto[1]) ?></strong>
    <p><?= e($veredicto[2]) ?></p>
</div>

<section class="crud-panel">
    <h3>Resultado por tabla</h3>
    <div class="crud-tabla-contenedor">
        <table class="crud-tabla">
            <thead><tr><th>Tabla</th><th>Estado</th><th>Filas leídas</th><th>Detalle</th></tr></thead>
            <tbody>
            <?php foreach ($pruebas as $p): ?>
                <tr>
                    <td><code><?= e($p['tabla']) ?></code></td>
                    <td><span class="crud-estado <?= $p['error'] ? 'crud-inactivo' : 'crud-activo' ?>"><?= $p['error'] ? 'Error' : 'Responde' ?></span></td>
                    <td><?= $p['error'] ? '—' : count($p['filas']) ?></td>
                    <td><?= $p['error'] ? e($p['mensaje']) : 'Consulta correcta' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if (!$usuarios['error'] && $usuarios['filas']): ?>
<section class="crud-panel">
    <h3>Usuarios que ve la aplicación</h3>
    <div class="crud-tabla-contenedor">
        <table class="crud-tabla">
            <thead><tr><th>ID</th><th>Usuario</th><th>Nombre</th><th>Rol</th><th>Estatus</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios['filas'] as $u): ?>
                <tr>
                    <td><?= e($u['id'] ?? '') ?></td>
                    <td><?= e($u['usuario'] ?? '') ?></td>
                    <td><?= e($u['nombre'] ?? '') ?></td>
                    <td><?= e($u['rol'] ?? '') ?></td>
                    <td><?= (string)($u['estatus'] ?? '') === '1' ? 'Activo' : 'Inactivo' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

</div>
