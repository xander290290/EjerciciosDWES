<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
require __DIR__ . '/../cabecera.php';

$expedicion = $datos['expedicion'];
$valores = $datos['valores'];
$errores = $datos['error'] === null ? [] : (array) $datos['error'];

// Variables que espera vistas/fragmentos/tripulacion.php
$personajes = $datos['personajes'];
$participaciones = $datos['participaciones'];

$selector = static function (string $nombre, string $etiqueta, array $opciones, mixed $actual, string $detalle = ''): void {
    ?>
    <label>
        <?= h($etiqueta) ?>
        <select name="<?= h($nombre) ?>" required>
            <option value="">Selecciona una opción</option>
            <?php foreach ($opciones as $opcion): ?>
                <option value="<?= h($opcion['id']) ?>" <?= (string) $opcion['id'] === (string) $actual ? 'selected' : '' ?>>
                    <?= h($opcion['nombre']) ?><?= $detalle !== '' ? ' (' . h($opcion[$detalle]) . ')' : '' ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <?php
};
?>
<section class="panel panel-formulario">
    <?php foreach ($errores as $error): ?>
        <p class="error" role="alert"><?= h($error) ?></p>
    <?php endforeach; ?>

    <form class="rejilla-formulario" action="/expediciones.php" method="post">
        <?php if ($expedicion === null): ?>
            <input type="hidden" name="accion" value="crear">
        <?php else: ?>
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
        <?php endif; ?>

        <label>
            Nombre
            <input type="text" name="nombre" maxlength="80" required value="<?= h($valores['nombre']) ?>">
        </label>
        <label>
            Fecha de salida
            <input type="date" name="fecha_salida" required value="<?= h($valores['fecha_salida']) ?>">
        </label>

        <?php $selector('base_id', 'Base', $datos['bases'], $valores['base_id'], 'planeta'); ?>
        <?php $selector('faccion_id', 'Facción', $datos['facciones'], $valores['faccion_id']); ?>
        <?php $selector('nave_id', 'Nave', $datos['naves'], $valores['nave_id']); ?>

        <div class="campo-ancho">
            <?php require __DIR__ . '/../fragmentos/tripulacion.php'; ?>
        </div>

        <div class="acciones campo-ancho">
            <button type="submit">Guardar</button>
            <a class="boton secundario" href="/expediciones.php<?= $expedicion === null ? '' : '?id=' . h($expedicion['id']) ?>">Cancelar</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../pie.php'; ?>
