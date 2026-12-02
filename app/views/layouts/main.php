<?php
/** Layout principal: menú lateral + barra superior. Recibe $tituloPagina, $menuActivo y $contenido. */
$menu = static fn(string $clave): string => ($menuActivo ?? '') === $clave ? 'activo' : '';
$nombreUsuario = (string)($_SESSION['usuario_nombre'] ?? $_SESSION['usuario_login'] ?? 'Usuario');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina ?? 'SISTEMA 18') ?> | SISTEMA 18</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

<div class="layout">

    <div class="menu-overlay" id="menuOverlay"></div>

    <aside class="sidebar">
        <div class="marca">
            <div class="marca-icono"><i data-lucide="truck" width="27"></i></div>
            <div class="marca-texto">
                <h2>SISTEMA 18</h2>
                <small>FLEET MANAGEMENT ERP</small>
            </div>
        </div>

        <div class="menu-titulo">NAVEGACIÓN</div>

        <a href="<?= e(enlace(['ruta' => 'panel'])) ?>" class="menu-link <?= $menu('panel') ?>">
            <i data-lucide="gauge"></i><span class="menu-texto">Panel</span>
        </a>
        <a href="<?= e(enlace(['ruta' => 'modulos'])) ?>" class="menu-link <?= $menu('modulos') ?>">
            <i data-lucide="grid-3x3"></i><span class="menu-texto">Módulos</span>
        </a>

        <div class="menu-titulo">SISTEMA</div>

        <?php if (($_SESSION['usuario_rol'] ?? '') === 'administrador'): ?>
            <a href="<?= e(enlace(['ruta' => 'usuarios'])) ?>" class="menu-link <?= $menu('usuarios') ?>">
                <i data-lucide="users"></i><span class="menu-texto">Usuarios</span>
            </a>
        <?php endif; ?>
        <a href="<?= e(enlace(['ruta' => 'reportes'])) ?>" class="menu-link <?= $menu('reportes') ?>">
            <i data-lucide="chart-column"></i><span class="menu-texto">Reportes</span>
        </a>

        <a href="<?= e(enlace(['ruta' => 'diagnostico'])) ?>" class="menu-link <?= $menu('diagnostico') ?>">
            <i data-lucide="activity"></i><span class="menu-texto">Diagnóstico</span>
        </a>

        <div class="sidebar-footer">SISTEMA 18 ERP<br>Versión <?= e(APP_VERSION) ?></div>
    </aside>

    <div class="principal">
        <header class="barra-superior">
            <div class="barra-izq">
                <button type="button" class="btn-menu" id="btnMenu" aria-label="Mostrar u ocultar el menú">☰</button>
                <h2><?= e($tituloPagina ?? '') ?></h2>
            </div>
            <div class="usuario">
                <div class="avatar"><?= e(mb_strtoupper(mb_substr($nombreUsuario, 0, 1))) ?></div>
                <span><?= e($nombreUsuario) ?></span>
                <form method="POST" action="<?= e(enlace(['ruta' => 'salir'])) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
                    <button type="submit" class="auth-salir">Salir</button>
                </form>
            </div>
        </header>

        <main class="contenido-panel">
            <?= $contenido ?>
        </main>
    </div>

</div>

<script src="assets/js/funciones.js"></script>
</body>
</html>
