<?php
$colores = [
    ['#eaf3ff', '#1769aa'],
    ['#fff2e5', '#d97706'],
    ['#e8f8ef', '#16845b'],
    ['#f1edff', '#7354b8'],
    ['#ffeef2', '#c04469'],
];
?>
<section id="modulos">

    <div class="titulo-modulos">
        <div>
            <span class="hero-etiqueta">20 MÓDULOS</span>
            <h2>Módulos del sistema</h2>
            <p>Selecciona el módulo que deseas administrar.</p>
        </div>

        <input type="search" id="buscarModulo" class="buscador-modulos" placeholder="Buscar módulo...">
    </div>

    <div class="modulos-grid" id="listaModulos">
        <?php foreach ($modulos as $numero => $meta): ?>
            <?php $color = $colores[($numero - 1) % count($colores)]; ?>

            <a class="tarjeta"
               href="<?= e(enlace(['ruta' => 'modulo', 'n' => $numero])) ?>"
               data-nombre="<?= e(mb_strtolower($meta['nombre'] . ' ' . $meta['descripcion'])) ?>">

                <div class="tarjeta-icono" style="background:<?= $color[0] ?>;color:<?= $color[1] ?>">
                    <i data-lucide="<?= e($meta['icono']) ?>"></i>
                </div>

                <h3><?= str_pad((string)$numero, 2, '0', STR_PAD_LEFT) ?> · <?= e($meta['nombre']) ?></h3>
                <p><?= e($meta['descripcion']) ?></p>
                <div class="tarjeta-pie">Abrir módulo →</div>
            </a>
        <?php endforeach; ?>
    </div>

    <div id="sinResultados" class="vacio">No se encontraron módulos con ese nombre.</div>

</section>
