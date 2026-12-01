<section class="crud-cabecera">
    <span class="hero-etiqueta">REPORTES</span>
    <h2>Reportes PDF administrativos</h2>
    <p>Abre un reporte, emítelo para registrar su hash SHA-256 y guárdalo como PDF desde el navegador.</p>
</section>

<section class="crud-panel">
    <div class="crud-tabla-contenedor">
        <table class="crud-tabla">
            <thead><tr><th>N°</th><th>Reporte</th><th>Módulos de origen</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($reportes as $numero => $reporte): ?>
                <tr>
                    <td><?= (int)$numero ?></td>
                    <td><strong><?= e($reporte['nombre']) ?></strong></td>
                    <td><?= implode(', ', array_map(static fn(int $n): string => 'Módulo ' . $n . ' · ' . modulos_config()[$n]['nombre'], $reporte['modulos'])) ?></td>
                    <td>
                        <a class="crud-boton crud-primario"
                           href="<?= e(enlace(['ruta' => 'reporte', 'n' => $numero])) ?>">Abrir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
