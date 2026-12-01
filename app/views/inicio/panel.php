<?php
/** Panel de control. Recibe $panel = ['hora', 'filas' => [['n','nombre','total']], 'error'] y $reportes. */
$filas = $panel['filas'] ?? [];
$total = (int)array_sum(array_column($filas, 'total'));
$conDatos = count(array_filter($filas, static fn(array $f): bool => $f['total'] > 0));
$ordenadas = $filas;
usort($ordenadas, static fn(array $a, array $b): int => $b['total'] <=> $a['total']);
$maximo = $ordenadas ? max(1, (int)$ordenadas[0]['total']) : 1;
$lider = $ordenadas && $ordenadas[0]['total'] > 0 ? $ordenadas[0] : null;

$paleta = ['#1769aa', '#f28c28', '#16845b', '#7354b8', '#c04469', '#94a3b8'];
$segmentos = [];

foreach (array_slice($ordenadas, 0, 5) as $i => $f) {
    if ($f['total'] > 0) {
        $segmentos[] = [$f['nombre'], (int)$f['total'], $paleta[$i]];
    }
}

$resto = $total - (int)array_sum(array_column($segmentos, 1));

if ($resto > 0) {
    $segmentos[] = ['Otros módulos', $resto, $paleta[5]];
}

$partes = [];
$inicio = 0.0;

foreach ($segmentos as [$nombreSeg, $valorSeg, $colorSeg]) {
    $fin = $inicio + ($valorSeg / $total * 100);
    $partes[] = $colorSeg . ' ' . round($inicio, 2) . '% ' . round($fin, 2) . '%';
    $inicio = $fin;
}

$gradiente = $partes ? 'conic-gradient(' . implode(', ', $partes) . ')' : 'conic-gradient(#e4eaf2 0 100%)';
$minutos = intdiv(max(0, time() - (int)($panel['hora'] ?? time())), 60);
?>
<section class="panel-cabecera">
    <div>
        <span class="hero-etiqueta">PANEL</span>
        <h2>Panel de control</h2>
        <p>Resumen de los registros de tus 20 módulos ·
            <?= $minutos === 0 ? 'actualizado hace un momento' : 'actualizado hace ' . $minutos . ' min' ?></p>
    </div>
    <a class="crud-boton crud-primario" href="<?= e(enlace(['ruta' => 'panel', 'actualizar' => 1])) ?>">Actualizar datos</a>
</section>

<?php if (($panel['error'] ?? '') !== ''): ?>
    <div class="aviso-panel">No se pudieron leer todos los datos de Supabase: <?= e($panel['error']) ?></div>
<?php endif; ?>

<section class="kpi-grid">
    <div class="kpi">
        <div class="kpi-icono" style="background:#eaf3ff;color:#1769aa"><i data-lucide="database"></i></div>
        <div><small>Registros base totales</small><strong><?= number_format($total) ?></strong></div>
    </div>
    <div class="kpi">
        <div class="kpi-icono" style="background:#e8f8ef;color:#16845b"><i data-lucide="layers"></i></div>
        <div><small>Módulos con datos</small><strong><?= (int)$conDatos ?> de <?= count($filas) ?></strong></div>
    </div>
    <div class="kpi">
        <div class="kpi-icono" style="background:#fff2e5;color:#d97706"><i data-lucide="trophy"></i></div>
        <div>
            <small>Módulo con más registros</small>
            <strong class="kpi-texto"><?= $lider ? e($lider['nombre']) . ' (' . (int)$lider['total'] . ')' : 'Sin datos aún' ?></strong>
        </div>
    </div>
    <div class="kpi">
        <div class="kpi-icono" style="background:#f1edff;color:#7354b8"><i data-lucide="file-text"></i></div>
        <div><small>Reportes PDF disponibles</small><strong><?= count($reportes) ?></strong></div>
    </div>
</section>

<section class="panel-grid">
    <div class="panel-caja">
        <h3>Registros por módulo</h3>
        <?php if (!$filas): ?>
            <p class="vacio" style="display:block">No hay datos para mostrar.</p>
        <?php endif; ?>
        <?php foreach ($ordenadas as $f): ?>
            <a class="barra-fila" href="<?= e(enlace(['ruta' => 'modulo', 'n' => $f['n']])) ?>">
                <span class="nombre"><?= str_pad((string)$f['n'], 2, '0', STR_PAD_LEFT) ?> · <?= e($f['nombre']) ?></span>
                <span class="barra-pista"><span class="barra-relleno" style="width:<?= round($f['total'] / $maximo * 100, 1) ?>%"></span></span>
                <b><?= (int)$f['total'] ?></b>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="panel-caja">
        <h3>Distribución</h3>
        <div class="dona" style="background:<?= e($gradiente) ?>">
            <div class="dona-centro"><div><strong><?= number_format($total) ?></strong><small>registros</small></div></div>
        </div>
        <ul class="leyenda">
            <?php foreach ($segmentos as [$nombreSeg, $valorSeg, $colorSeg]): ?>
                <li><i style="background:<?= e($colorSeg) ?>"></i><span><?= e($nombreSeg) ?></span><b><?= (int)$valorSeg ?></b></li>
            <?php endforeach; ?>
            <?php if (!$segmentos): ?><li><span>Aún no hay registros.</span></li><?php endif; ?>
        </ul>
    </div>
</section>

<section class="accesos">
    <a class="acceso" href="<?= e(enlace(['ruta' => 'modulos'])) ?>"><i data-lucide="grid-3x3"></i> Todos los módulos</a>
    <a class="acceso" href="<?= e(enlace(['ruta' => 'reportes'])) ?>"><i data-lucide="chart-column"></i> Reportes PDF</a>
    <a class="acceso" href="<?= e(enlace(['ruta' => 'usuarios'])) ?>"><i data-lucide="users"></i> Usuarios</a>
    <a class="acceso" href="<?= e(enlace(['ruta' => 'modulo', 'n' => 1])) ?>"><i data-lucide="settings"></i> Configuración central</a>
</section>
