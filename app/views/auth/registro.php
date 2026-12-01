<main class="auth-contenedor">
    <section class="auth-tarjeta">
        <span class="auth-etiqueta">SISTEMA DE GESTIÓN EMPRESARIAL</span>
        <h1>Crear cuenta</h1>
        <p>Completa tus datos para ingresar al sistema.</p>

        <?php if ($error !== ''): ?><div class="auth-error"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" action="<?= e(enlace(['ruta' => 'registro'])) ?>" autocomplete="on">
            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
            <label for="nombre">Nombre completo</label>
            <input id="nombre" name="nombre" type="text" maxlength="100" value="<?= e($valores['nombre']) ?>" autocomplete="name" required>
            <label for="usuario">Usuario</label>
            <input id="usuario" name="usuario" type="text" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" value="<?= e($valores['usuario']) ?>" autocomplete="username" required>
            <label for="email">Correo electrónico</label>
            <input id="email" name="email" type="email" maxlength="120" value="<?= e($valores['email']) ?>" autocomplete="email" required>
            <label for="password">Contraseña (mínimo 8 caracteres)</label>
            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
            <label for="password2">Repetir contraseña</label>
            <input id="password2" name="password2" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
            <button class="auth-boton" type="submit">Crear cuenta y entrar</button>
        </form>

        <div class="auth-pie">¿Ya tienes cuenta? <a href="<?= e(enlace(['ruta' => 'login'])) ?>">Iniciar sesión</a></div>
    </section>
</main>
