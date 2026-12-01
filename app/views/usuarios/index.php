<?php
/**
 * Usuarios del sistema (tbl_18_usuarios).
 * Variables: $registros, $valores, $idEditar, $roles, $resumen, $mensaje, $error, $token.
 */
$editando = $idEditar !== '';
$url = enlace(['ruta' => 'usuarios']);
?>
<div class="crud-modulo">

<section class="crud-cabecera">
    <span class="hero-etiqueta">SISTEMA</span>
    <h2>Usuarios del sistema</h2>
    <p>Crea las cuentas que luego se asignan en los 20 módulos (pestaña «Asignaciones»).</p>
    <div class="crud-chips"><span>tbl_18_usuarios</span></div>
</section>

<?php if ($mensaje !== ''): ?>
    <div class="crud-mensaje"><?= e($mensaje) ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="crud-error"><?= e($error) ?></div>
<?php endif; ?>

<section class="crud-resumen">
    <?php foreach ($resumen as [$etiqueta, $valorResumen]): ?>
        <div class="crud-indicador">
            <span><?= e($etiqueta) ?></span>
            <strong><?= e($valorResumen) ?></strong>
        </div>
    <?php endforeach; ?>
</section>

<section class="crud-panel">
    <h3><?= $editando ? 'Editar' : 'Registrar' ?> usuario</h3>

    <form method="POST" action="<?= e($url) ?>" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
        <input type="hidden" name="accion" value="<?= $editando ? 'actualizar' : 'registrar' ?>">
        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= e($idEditar) ?>">
        <?php endif; ?>

        <fieldset class="crud-grupo">
            <legend>Datos de la cuenta</legend>
            <div class="crud-formulario">
                <div class="crud-campo">
                    <label for="campo_usuario">Usuario</label>
                    <input type="text" id="campo_usuario" name="usuario" value="<?= e($valores['usuario']) ?>"
                           maxlength="50" placeholder="Ej.: jperez" required>
                    <small class="crud-ayuda" style="color:#64748b">Sin espacios; se guarda en minúsculas.</small>
                </div>
                <div class="crud-campo">
                    <label for="campo_nombre">Nombre completo</label>
                    <input type="text" id="campo_nombre" name="nombre" value="<?= e($valores['nombre']) ?>"
                           maxlength="100" placeholder="Ej.: Juan Pérez" required>
                </div>
                <div class="crud-campo">
                    <label for="campo_email">Correo electrónico</label>
                    <input type="text" id="campo_email" name="email" value="<?= e($valores['email']) ?>"
                           maxlength="120" placeholder="Opcional">
                </div>
                <div class="crud-campo">
                    <label for="campo_rol">Rol</label>
                    <select id="campo_rol" name="rol">
                        <?php foreach ($roles as $clave => $texto): ?>
                            <option value="<?= e($clave) ?>" <?= (string)$clave === $valores['rol'] ? 'selected' : '' ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="crud-campo">
                    <label for="campo_estatus">Estatus</label>
                    <select id="campo_estatus" name="estatus">
                        <option value="1" <?= $valores['estatus'] === '1' ? 'selected' : '' ?>>Activo</option>
                        <option value="2" <?= $valores['estatus'] === '2' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
            </div>
        </fieldset>

        <fieldset class="crud-grupo">
            <legend>Contraseña</legend>
            <div class="crud-formulario">
                <div class="crud-campo">
                    <label for="campo_password">Contraseña</label>
                    <input type="password" id="campo_password" name="password" minlength="8" maxlength="72"
                           autocomplete="new-password" required>
                    <small class="crud-ayuda" style="color:#64748b">
                        <?= $editando ? 'Obligatoria al guardar: escribe una nueva (o la misma).' : 'Mínimo 8 caracteres.' ?>
                    </small>
                </div>
                <div class="crud-campo">
                    <label for="campo_password2">Repetir contraseña</label>
                    <input type="password" id="campo_password2" name="password2" minlength="8" maxlength="72"
                           autocomplete="new-password" required>
                </div>
            </div>
        </fieldset>

        <div class="crud-botones">
            <button type="submit" class="crud-boton crud-primario">
                <?= $editando ? 'Guardar cambios' : 'Registrar usuario' ?>
            </button>
            <?php if ($editando): ?>
                <a class="crud-boton crud-secundario" href="<?= e($url) ?>">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="crud-panel">
    <h3>Usuarios registrados</h3>

    <div class="crud-tabla-contenedor">
        <table class="crud-tabla" data-export="usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estatus</th>
                    <th>Creado</th>
                    <th class="no-orden">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$registros): ?>
                <tr><td colspan="8">No hay usuarios registrados. Crea el primero con el formulario de arriba.</td></tr>
            <?php else: ?>
                <?php foreach ($registros as $r): ?>
                    <?php $activo = (string)($r['estatus'] ?? '') === '1'; ?>
                    <tr>
                        <td><?= e($r['id'] ?? '') ?></td>
                        <td><?= e($r['usuario'] ?? '') ?></td>
                        <td><?= e($r['nombre'] ?? '') ?></td>
                        <td><?= e($r['email'] ?? '') ?></td>
                        <td><?= e($roles[$r['rol'] ?? ''] ?? ($r['rol'] ?? '')) ?></td>
                        <td><span class="crud-estado <?= $activo ? 'crud-activo' : 'crud-inactivo' ?>"><?= $activo ? 'Activo' : 'Inactivo' ?></span></td>
                        <td><?= e(fecha_corta((string)($r['created_at'] ?? ''))) ?></td>
                        <td>
                            <div class="crud-acciones">
                                <a class="crud-boton crud-editar" href="<?= e(enlace(['ruta' => 'usuarios', 'editar' => $r['id'] ?? ''])) ?>">Editar</a>

                                <form method="POST" action="<?= e($url) ?>"
                                      data-confirmar="¿Deseas eliminar este usuario?"
                                      onsubmit="return confirm('¿Deseas eliminar este usuario?');">
                                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?= e($r['id'] ?? '') ?>">
                                    <button type="submit" class="crud-boton crud-eliminar">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

</div>
