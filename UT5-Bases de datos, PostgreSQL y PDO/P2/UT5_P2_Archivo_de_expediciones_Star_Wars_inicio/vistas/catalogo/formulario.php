<?php

/*
 * Formulario común de alta y edición. Antes de cargarlo, la vista de la sección define:
 *   $seccion  clave de la sección.
 *   $catalogo registro (fila guardada o null en el alta), etiqueta (del campo nombre) y
 *             selector (opcional: nombre, etiqueta, opciones con id y nombre, y seleccionado).
 */

use function Archivo\Soporte\h;

require __DIR__ . '/../cabecera.php';
$registro = $catalogo['registro'];
$errores = $datos['error'] === null ? [] : (array) $datos['error'];
?>
<section class="panel panel-formulario">
    <?php foreach ($errores as $error): ?>
        <p class="error" role="alert"><?= h($error) ?></p>
    <?php endforeach; ?>

    <form class="campos" action="/<?= h($seccion) ?>.php" method="post">
        <?php if ($registro === null): ?>
            <input type="hidden" name="accion" value="crear">
        <?php else: ?>
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= h($registro['id']) ?>">
        <?php endif; ?>

        <label>
            <?= h($catalogo['etiqueta']) ?>
            <input type="text" name="nombre" maxlength="80" required value="<?= h($registro['nombre'] ?? '') ?>">
        </label>

        <?php if (isset($catalogo['selector'])): ?>
            <?php $selector = $catalogo['selector']; ?>
            <label>
                <?= h($selector['etiqueta']) ?>
                <select name="<?= h($selector['nombre']) ?>" required>
                    <option value="">Selecciona una opción</option>
                    <?php foreach ($selector['opciones'] as $opcion): ?>
                        <option value="<?= h($opcion['id']) ?>" <?= (string) $opcion['id'] === (string) $selector['seleccionado'] ? 'selected' : '' ?>><?= h($opcion['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a class="boton secundario" href="/<?= h($seccion) ?>.php<?= $registro === null ? '' : '?id=' . h($registro['id']) ?>">Cancelar</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../pie.php'; ?>
