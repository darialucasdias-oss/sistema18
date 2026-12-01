<?php
/** Reporte imprimible (sin layout). */
$coincide = $ultima !== null && ($ultima['hash_sha256'] ?? '') === $hashActual;
$totalRegistros = array_sum(array_map(static fn(array $fuente): int => count($fuente['registros']), $fuentes));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($nombre) ?> | SISTEMA 18</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="pagina-reporte">

<div class="acciones">
    <button type="button" onclick="window.print()">Imprimir / Guardar como PDF</button>

    <form method="POST" action="<?= e(enlace(['ruta' => 'reporte', 'n' => $numero])) ?>" style="display:inline">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
        <button type="submit">Emitir y registrar hash</button>
    </form>

    <a class="boton" href="<?= e(enlace(['ruta' => 'reportes'])) ?>">Volver</a>
</div>

<?php if ($mensaje !== ''): ?><div class="aviso ok acciones"><?= e($mensaje) ?></div><?php endif; ?>
<?php foreach ($errores as $textoError): ?><div class="aviso error acciones"><?= e($textoError) ?></div><?php endforeach; ?>

<div class="reporte">
    <h1>Reporte <?= (int)$numero ?>: <?= e($nombre) ?></h1>

    <div class="informacion">
        <strong>Sistema:</strong> Fleet Management &amp; Heavy Freight ERP<br>
        <strong>Módulos de origen:</strong>
        <?php foreach ($fuentes as $indice => $fuente): ?><?= $indice ? ' · ' : '' ?><?= (int)$fuente['numero'] ?> · <?= e($fuente['nombre']) ?><?php endforeach; ?><br>
        <strong>Fecha de generación:</strong> <?= e($generado) ?><br>
        <strong>Total de registros:</strong> <?= number_format($totalRegistros) ?><br>
        <strong>Hash SHA-256 del contenido actual:</strong> <span class="hash"><?= e($hashActual) ?></span><br>
        <strong>Último hash emitido:</strong>
        <span class="hash"><?= e($ultima['hash_sha256'] ?? 'Sin emisiones registradas') ?></span>
        <?php if ($ultima !== null): ?>
            <em class="<?= $coincide ? 'verificado' : 'modificado' ?>">
                <?= $coincide ? '✔ El contenido coincide con la emisión' : '⚠ El contenido cambió desde la última emisión' ?>
            </em>
        <?php endif; ?>
    </div>

    <?php foreach ($fuentes as $fuente): ?>
        <h2>Módulo <?= (int)$fuente['numero'] ?>: <?= e($fuente['nombre']) ?> — Registros (<code><?= e($fuente['tabla_base']) ?></code>)</h2>
        <table>
            <thead>
                <tr>
                    <?php foreach ($fuente['columnas'] as $columna): ?>
                        <th><?= e($fuente['definicion']['campos'][$columna]['label'] ?? $columna) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($fuente['registros']): ?>
                <?php foreach ($fuente['registros'] as $fila): ?>
                    <tr>
                        <?php foreach ($fuente['columnas'] as $columna): ?>
                            <td><?= strip_tags(celda($columna, $fila, $fuente['definicion'], [])) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="<?= max(1, count($fuente['columnas'])) ?>">No hay registros disponibles.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <h3>Asignaciones del módulo <?= (int)$fuente['numero'] ?> (<code><?= e($fuente['tabla_rel']) ?></code>)</h3>
        <table>
            <thead><tr><th>Fecha de asignación</th><th>Usuario</th><th>Estado</th></tr></thead>
            <tbody>
            <?php if ($fuente['asignaciones']): ?>
                <?php foreach ($fuente['asignaciones'] as $fila): ?>
                    <tr>
                        <td><?= e(substr((string)($fila['fecha_asignacion'] ?? ''), 0, 10)) ?></td>
                        <td>#<?= e($fila['usuario_id'] ?? '') ?></td>
                        <td><?= e(ucfirst((string)($fila['estado'] ?? ''))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">Sin asignaciones.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    <?php endforeach; ?>

    <?php if ($emisiones): ?>
        <h2>Historial de emisiones</h2>
        <table>
            <thead><tr><th>Fecha</th><th>Hash SHA-256</th></tr></thead>
            <tbody>
            <?php foreach ($emisiones as $fila): ?>
                <tr>
                    <td><?= e(fecha_corta((string)($fila['created_at'] ?? ''))) ?></td>
                    <td class="hash"><?= e($fila['hash_sha256'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p class="pie">Documento generado por Fleet Management &amp; Heavy Freight ERP.</p>
</div>

</body>
</html>
