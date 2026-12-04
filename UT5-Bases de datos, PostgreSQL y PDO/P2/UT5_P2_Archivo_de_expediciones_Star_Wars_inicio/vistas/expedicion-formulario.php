<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
require __DIR__ . '/cabecera.php';
$valores = $datos['valores'];

$personajes = $datos['personajes'];

$opcionesSelect = static function (array $opciones, string $elegido): void {
    foreach ($opciones as $id => $texto) {
        $marcado = (string) $id === $elegido ? ' selected' : '';
        echo '<option value="' . h($id) . '"' . $marcado . '>' . h($texto) . '</option>';
    }
};
?>
<?php if ($datos['errores'] !== []): ?>
    <div class="error" role="alert">
        <p>Revisa los datos de la expedición:</p>
        <ul>
            <?php foreach ($datos['errores'] as $error): ?>
                <li><?= h($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="panel panel-formulario campos" action="/expedicion-nueva.php" method="post">
    <div class="rejilla-formulario">
        <label class="campo-ancho">
            Nombre
            <input type="text" name="nombre" maxlength="80" required value="<?= h($valores['nombre']) ?>">
        </label>
        <label>
            Fecha de salida
            <input type="date" name="fecha_salida" required value="<?= h($valores['fecha_salida']) ?>">
        </label>
        <label>
            Base de salida
            <select name="base_id" required>
                <option value="">Selecciona una base</option>
                <?php $opcionesSelect($datos['bases'], $valores['base_id']); ?>
            </select>
        </label>
        <label>
            Facción organizadora
            <select name="faccion_id" required>
                <option value="">Selecciona una facción</option>
                <?php $opcionesSelect($datos['facciones'], $valores['faccion_id']); ?>
            </select>
        </label>
        <label>
            Nave
            <select name="nave_id" required>
                <option value="">Selecciona una nave</option>
                <?php $opcionesSelect($datos['naves'], $valores['nave_id']); ?>
            </select>
        </label>
    </div>

    <?php require __DIR__ . '/fragmentos/tripulacion.php'; ?>

    <div class="acciones">
        <button type="submit">Registrar expedición</button>
        <a class="boton secundario" href="/expediciones.php">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/pie.php'; ?>
