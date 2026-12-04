<?php

use function Archivo\Soporte\h;

$seccion = 'naves';
require __DIR__ . '/cabecera.php';
$nave = $datos['nave'];
$accion = $nave === null ? '/nave-formulario.php' : '/nave-formulario.php?id=' . $nave['id'];
?>
<?php if ($datos['error'] !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form class="panel panel-formulario campos" action="<?= h($accion) ?>" method="post">
    <label>
        Nombre de la nave
        <input type="text" name="nombre" maxlength="80" required value="<?= h($datos['nombre']) ?>">
    </label>
    <div class="acciones">
        <button type="submit"><?= $nave === null ? 'Crear nave' : 'Guardar cambios' ?></button>
        <a class="boton secundario" href="/naves.php">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/pie.php'; ?>
