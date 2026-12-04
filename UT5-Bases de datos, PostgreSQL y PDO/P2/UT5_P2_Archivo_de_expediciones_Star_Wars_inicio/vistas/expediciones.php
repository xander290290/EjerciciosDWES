<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
require __DIR__ . '/cabecera.php';
?>
<div class="barra-contenido entre">
    <form class="filtros" action="/expediciones.php" method="get">
        <label>
            Planeta de la base
            <select name="planeta">
                <option value="">Todos los planetas</option>
                <?php foreach ($datos['planetas'] as $id => $nombre): ?>
                    <option value="<?= h($id) ?>" <?= $id === $datos['planeta'] ? 'selected' : '' ?>><?= h($nombre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Facción organizadora
            <select name="faccion">
                <option value="">Todas las facciones</option>
                <?php foreach ($datos['facciones'] as $id => $nombre): ?>
                    <option value="<?= h($id) ?>" <?= $id === $datos['faccion'] ? 'selected' : '' ?>><?= h($nombre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>
    <?php if ($datos['gestor']): ?>
        <a class="boton" href="/expedicion-nueva.php">Registrar expedición</a>
    <?php endif; ?>
</div>

<?php if ($datos['expediciones'] === []): ?>
    <p class="vacio">No hay expediciones que cumplan los filtros.</p>
<?php else: ?>
    <div class="tabla tabla-ancha">
        <table>
            <thead>
            <tr>
                <th scope="col">Expedición</th>
                <th scope="col">Salida</th>
                <th scope="col">Base</th>
                <th scope="col">Planeta</th>
                <th scope="col">Facción</th>
                <th scope="col">Nave</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($datos['expediciones'] as $expedicion): ?>
                <tr>
                    <td><a href="/expedicion.php?id=<?= h($expedicion['id']) ?>"><?= h($expedicion['nombre']) ?></a></td>
                    <td><time datetime="<?= h($expedicion['fecha_salida']) ?>"><?= h($expedicion['fecha']) ?></time></td>
                    <td><?= h($expedicion['base']) ?></td>
                    <td><?= h($expedicion['planeta']) ?></td>
                    <td><?= h($expedicion['faccion']) ?></td>
                    <td><?= h($expedicion['nave']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
