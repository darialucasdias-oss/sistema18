<?php
/**
 * Vista del Módulo 17: Generación de Reportes PDF Administrativos.
 * Define su color y su guía propia y reutiliza el parcial _crud.php.
 */
$acento = '#1d4ed8';
$guia = ['Aquí se configuran los reportes: frecuencia, formato y quién los recibe.', 'Abre un reporte desde la lista de abajo y pulsa «Emitir» para registrar su hash SHA-256.', 'Si los datos cambian después de emitir, el reporte lo indica.'];

require APP_PATH . '/views/modulos/_crud.php';
?>

<section class="crud-panel">
    <h3>Reportes PDF disponibles</h3>
    <p>Cada reporte se abre en una vista imprimible; desde allí puedes emitirlo (registra su hash SHA-256) y guardarlo como PDF.</p>
    <div class="crud-reportes">
        <?php foreach (reportes_config() as $numeroReporte => $reporte): ?>
            <a class="crud-boton crud-secundario"
               href="<?= e(enlace(['ruta' => 'reporte', 'n' => $numeroReporte])) ?>">
                Reporte <?= (int)$numeroReporte ?> · <?= e($reporte['nombre']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
