<?php
/**
 * Parcial CRUD compartido por los 20 módulos.
 * Variables: $modulo, $numero, $tab, $pestanas, $entidad, $registros, $valores,
 * $idEditar, $opcionesRef, $resumen, $mensaje, $error, $token, $busqueda.
 */
$urlPestana = enlace(['ruta' => 'modulo', 'n' => $numero, 'tab' => $tab]);
$editando = $idEditar !== '';
$etiquetasBase = ['id' => 'ID', 'created_at' => 'Fecha de creación'];
?>
<div class="crud-modulo" style="--acento: <?= e($acento ?? '#1769aa') ?>">

<a class="crud-volver" href="<?= e(enlace(['ruta' => 'modulos'])) ?>">← Volver a los módulos</a>

<section class="crud-cabecera">
    <span class="hero-etiqueta">MÓDULO <?= str_pad((string)(int)$numero, 2, '0', STR_PAD_LEFT) ?></span>
    <h2>Módulo <?= (int)$numero ?>: <?= e($modulo['nombre']) ?></h2>
    <p><?= e($modulo['ayuda']) ?></p>
    <div class="crud-chips">
        <?php foreach ($pestanas as $def): ?>
            <span><?= e($def['tabla']) ?></span>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($mensaje !== ''): ?>
    <div class="crud-mensaje"><?= e($mensaje) ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="crud-error"><?= e($error) ?></div>
<?php endif; ?>

<nav class="crud-tabs">
    <?php foreach ($pestanas as $clave => $def): ?>
        <a class="crud-tab <?= $clave === $tab ? 'activa' : '' ?>"
           href="<?= e(enlace(['ruta' => 'modulo', 'n' => $numero, 'tab' => $clave])) ?>">
            <i data-lucide="<?= e($def['icono']) ?>"></i>
            <?= e($def['titulo']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<section class="crud-resumen">
    <?php foreach ($resumen as [$etiqueta, $valorResumen]): ?>
        <div class="crud-indicador">
            <span><?= e($etiqueta) ?></span>
            <strong><?= e($valorResumen) ?></strong>
        </div>
    <?php endforeach; ?>
</section>

<?php if (!empty($guia) && $tab === 'base'): ?>
    <section class="crud-guia">
        <h4>Guía de este módulo</h4>
        <ul>
            <?php foreach ($guia as $consejo): ?>
                <li><?= e($consejo) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<section class="crud-panel">
    <h3><?= $editando ? 'Editar' : 'Registrar' ?> <?= e($entidad['singular']) ?></h3>

    <form method="POST" action="<?= e($urlPestana) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
        <input type="hidden" name="accion" value="<?= $editando ? 'actualizar' : 'registrar' ?>">
        <?php if ($editando): ?>
            <input type="hidden" name="id" value="<?= e($idEditar) ?>">
        <?php endif; ?>

        <?php
        $grupos = [];

        foreach ($entidad['campos'] as $nombre => $campo) {
            if (empty($campo['auto'])) {
                $grupos[$campo['grupo'] ?? 'Datos generales'][$nombre] = $campo;
            }
        }
        ?>

        <?php foreach ($grupos as $tituloGrupo => $camposGrupo): ?>
        <fieldset class="crud-grupo">
            <legend><?= e($tituloGrupo) ?></legend>
            <div class="crud-formulario">
            <?php foreach ($camposGrupo as $nombre => $campo): ?>
                <?php $valor = (string)($valores[$nombre] ?? ''); ?>
                <div class="crud-campo">
                    <label for="campo_<?= e($nombre) ?>"><?= e($campo['label']) ?></label>

                    <?php if ($campo['tipo'] === 'select'): ?>
                        <select id="campo_<?= e($nombre) ?>" name="<?= e($nombre) ?>">
                            <?php foreach ($campo['opciones'] as $clave => $texto): ?>
                                <option value="<?= e($clave) ?>" <?= (string)$clave === $valor ? 'selected' : '' ?>>
                                    <?= e($texto) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php elseif ($campo['tipo'] === 'ref'): ?>
                        <?php $opciones = $opcionesRef[$nombre] ?? []; ?>
                        <select id="campo_<?= e($nombre) ?>" name="<?= e($nombre) ?>" required>
                            <option value="">— Selecciona —</option>
                            <?php foreach ($opciones as $clave => $texto): ?>
                                <option value="<?= e($clave) ?>" <?= (string)$clave === $valor ? 'selected' : '' ?>>
                                    <?= e($texto) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (!$opciones): ?>
                            <small class="crud-ayuda">
                                No hay opciones disponibles. Primero registra elementos en la tabla
                                <?= e($campo['ref']['tabla']) ?>.
                                <?php if ($campo['ref']['tabla'] === 'tbl_18_usuarios'): ?>
                                    <a href="<?= e(enlace(['ruta' => 'usuarios'])) ?>"><strong>Crear usuarios →</strong></a>
                                    · <a href="<?= e(enlace(['ruta' => 'diagnostico'])) ?>">¿Ya creaste uno? Ver diagnóstico</a>
                                <?php endif; ?>
                            </small>
                        <?php endif; ?>

                    <?php elseif ($campo['tipo'] === 'date'): ?>
                        <input type="date" id="campo_<?= e($nombre) ?>" name="<?= e($nombre) ?>"
                               value="<?= e(substr($valor, 0, 10)) ?>" required>

                    <?php elseif ($campo['tipo'] === 'number' || $campo['tipo'] === 'decimal'): ?>
                        <?php $paso = $campo['tipo'] === 'number' ? '1' : number_format(10 ** -((int)($campo['dec'] ?? 2)), (int)($campo['dec'] ?? 2), '.', ''); ?>
                        <input type="number" step="<?= e($paso) ?>" id="campo_<?= e($nombre) ?>" name="<?= e($nombre) ?>"
                               value="<?= e($valor) ?>"
                               <?= isset($campo['min']) ? 'min="' . e($campo['min']) . '"' : '' ?>
                               <?= isset($campo['max']) ? 'max="' . e($campo['max']) . '"' : '' ?>
                               <?= !empty($campo['requerido']) ? 'required' : '' ?>>

                    <?php else: ?>
                        <input type="text" id="campo_<?= e($nombre) ?>" name="<?= e($nombre) ?>"
                               value="<?= e($valor) ?>"
                               maxlength="<?= (int)($campo['max'] ?? 255) ?>"
                               placeholder="<?= e($campo['placeholder'] ?? '') ?>"
                               <?= !empty($campo['requerido']) ? 'required' : '' ?>>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div>
        </fieldset>
        <?php endforeach; ?>

        <div class="crud-botones">
            <button type="submit" class="crud-boton crud-primario">
                <?= $editando ? 'Guardar cambios' : 'Registrar ' . e($entidad['singular']) ?>
            </button>

            <?php if ($editando): ?>
                <a class="crud-boton crud-secundario" href="<?= e($urlPestana) ?>">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="crud-panel">
    <h3><?= e($pestanas[$tab]['titulo']) ?> registrados</h3>

    <?php if (!empty($entidad['buscables'])): ?>
        <form method="GET" class="crud-buscador">
            <input type="hidden" name="ruta" value="modulo">
            <input type="hidden" name="n" value="<?= (int)$numero ?>">
            <input type="hidden" name="tab" value="<?= e($tab) ?>">
            <input type="search" name="buscar" value="<?= e($busqueda) ?>" placeholder="Buscar...">
            <button type="submit" class="crud-boton crud-primario">Buscar</button>
            <a class="crud-boton crud-secundario" href="<?= e($urlPestana) ?>">Limpiar</a>
        </form>
    <?php endif; ?>

    <div class="crud-tabla-contenedor">
        <table class="crud-tabla" data-export="modulo<?= (int)$numero ?>_<?= e($tab) ?>">
            <thead>
                <tr>
                    <?php foreach ($entidad['columnas'] as $columna): ?>
                        <th><?= e($entidad['campos'][$columna]['label'] ?? $etiquetasBase[$columna] ?? $columna) ?></th>
                    <?php endforeach; ?>
                    <th class="no-orden">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$registros): ?>
                <tr><td colspan="<?= count($entidad['columnas']) + 1 ?>">No hay registros disponibles.</td></tr>
            <?php else: ?>
                <?php foreach ($registros as $registro): ?>
                    <tr>
                        <?php foreach ($entidad['columnas'] as $columna): ?>
                            <td><?= celda($columna, $registro, $entidad, $opcionesRef) ?></td>
                        <?php endforeach; ?>
                        <td>
                            <div class="crud-acciones">
                                <a class="crud-boton crud-editar"
                                   href="<?= e(enlace(['ruta' => 'modulo', 'n' => $numero, 'tab' => $tab, 'editar' => $registro['id'] ?? ''])) ?>">
                                    Editar
                                </a>

                                <form method="POST" action="<?= e($urlPestana) ?>"
                                      data-confirmar="¿Deseas eliminar este registro?"
                                      onsubmit="return confirm('¿Deseas eliminar este registro?');">
                                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id" value="<?= e($registro['id'] ?? '') ?>">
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
