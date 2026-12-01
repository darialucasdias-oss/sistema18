<main class="auth-contenedor">
    <section class="auth-tarjeta">
        <span class="auth-etiqueta">SISTEMA DE GESTIÓN EMPRESARIAL</span>
        <h1>Iniciar sesión</h1>
        <p>Ingresa con tu usuario o correo y contraseña.</p>

        <?php if ($error !== ''): ?><div class="auth-error"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" action="<?= e(enlace(['ruta' => 'login'])) ?>" autocomplete="on">
            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
            <label for="identificador">Usuario o correo</label>
            <input id="identificador" name="identificador" type="text" value="<?= e($identificador) ?>" autocomplete="username" required autofocus>
            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="auth-boton" type="submit">Entrar</button>
        </form>

        <div class="auth-pie">¿Aún no tienes cuenta? <a href="<?= e(enlace(['ruta' => 'registro'])) ?>">Crear cuenta</a></div>
    </section>
</main>
