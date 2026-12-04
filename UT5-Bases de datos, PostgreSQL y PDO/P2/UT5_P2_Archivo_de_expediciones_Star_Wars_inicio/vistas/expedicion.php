<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
require __DIR__ . '/cabecera.php';
$expedicion = $datos['expedicion'];
?>
<section class="panel" aria-label="Datos de la expedición">
    <dl class="ficha-datos">
        <div>
            <dt>Fecha de salida</dt>
            <dd><time datetime="<?= h($expedicion['fecha_salida']) ?>"><?= h($expedicion['fecha']) ?></time></dd>
        </div>
        <div>
            <dt>Base</dt>
            <dd><?= h($expedicion['base']) ?></dd>
        </div>
        <div>
            <dt>Planeta</dt>
            <dd><?= h($expedicion['planeta']) ?></dd>
        </div>
        <div>
            <dt>Facción organizadora</dt>
            <dd><?= h($expedicion['faccion']) ?></dd>
        </div>
        <div>
            <dt>Nave</dt>
            <dd><?= h($expedicion['nave']) ?></dd>
        </div>
    </dl>
</section>

<section class="panel bloque-separado" aria-labelledby="titulo-tripulacion">
    <h2 id="titulo-tripulacion">Tripulación</h2>
    <?php if ($datos['tripulacion'] === []): ?>
        <p class="vacio">No hay tripulantes registrados.</p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($datos['tripulacion'] as $tripulante): ?>
                <li><?= h($tripulante['personaje']) ?> <span>· <?= h($tripulante['cometido']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<p><a class="boton secundario" href="/expediciones.php">Volver a expediciones</a></p>
<?php require __DIR__ . '/pie.php'; ?>
