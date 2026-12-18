<?php

use Archivo\Seguridad\Acceso;
use function Archivo\Soporte\h;

$seccion = 'expediciones';
require __DIR__ . '/../cabecera.php';
$expedicion = $datos['expedicion'];
?>
<section class="panel">
    <dl class="ficha-datos">
        <div><dt>ID</dt><dd><?= h($expedicion['id']) ?></dd></div>
        <div><dt>Salida</dt><dd><time datetime="<?= h($expedicion['fecha_salida']) ?>"><?= h($expedicion['fecha']) ?></time></dd></div>
        <div><dt>Base</dt><dd><a href="/bases.php?id=<?= h($expedicion['base_id']) ?>"><?= h($expedicion['base']) ?></a></dd></div>
        <div><dt>Planeta</dt><dd><a href="/planetas.php?id=<?= h($expedicion['planeta_id']) ?>"><?= h($expedicion['planeta']) ?></a></dd></div>
        <div><dt>Facción</dt><dd><a href="/facciones.php?id=<?= h($expedicion['faccion_id']) ?>"><?= h($expedicion['faccion']) ?></a></dd></div>
        <div><dt>Nave</dt><dd><a href="/naves.php?id=<?= h($expedicion['nave_id']) ?>"><?= h($expedicion['nave']) ?></a></dd></div>
    </dl>
</section>

<section class="panel bloque-separado">
    <h2>Tripulación</h2>
    <?php if ($datos['tripulacion'] === []): ?>
        <p class="vacio">Esta expedición no tiene tripulación registrada.</p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($datos['tripulacion'] as $tripulante): ?>
                <li>
                    <a href="/personajes.php?id=<?= h($tripulante['personaje_id']) ?>"><?= h($tripulante['personaje']) ?></a>
                    <span>· <?= h($tripulante['cometido']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<div class="acciones bloque-separado">
    <a class="boton secundario" href="/expediciones.php">Volver al listado</a>
    <?php if (Acceso::esGestor()): ?>
        <a class="boton" href="/expediciones.php?accion=editar&amp;id=<?= h($expedicion['id']) ?>">Editar</a>
        <form action="/expediciones.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../pie.php'; ?>
