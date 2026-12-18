<?php

use Archivo\Seguridad\Acceso;
use function Archivo\Soporte\h;

$seccion = 'expediciones';
require __DIR__ . '/../cabecera.php';

$selector = static function (string $nombre, string $etiqueta, array $opciones, ?int $actual): void {
    ?>
    <label>
        <?= h($etiqueta) ?>
        <select name="<?= h($nombre) ?>">
            <option value="">Todos</option>
            <?php foreach ($opciones as $opcion): ?>
                <option value="<?= h($opcion['id']) ?>" <?= (int) $opcion['id'] === $actual ? 'selected' : '' ?>><?= h($opcion['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <?php
};
?>
<div class="barra-contenido entre">
    <form class="filtros" action="/expediciones.php" method="get">
        <?php $selector('planeta', 'Planeta', $datos['planetas'], $datos['planeta']); ?>
        <?php $selector('faccion', 'Facción', $datos['facciones'], $datos['faccion']); ?>
        <button type="submit">Filtrar</button>
    </form>
    <?php if (Acceso::esGestor()): ?>
        <a class="boton" href="/expediciones.php?accion=nueva">Alta de expedición</a>
    <?php endif; ?>
</div>

<?php if ($datos['expediciones'] === []): ?>
    <p class="vacio">No hay expediciones que cumplan los filtros elegidos.</p>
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
                        <td><a href="/expediciones.php?id=<?= h($expedicion['id']) ?>"><?= h($expedicion['nombre']) ?></a></td>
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
<?php require __DIR__ . '/../pie.php'; ?>
