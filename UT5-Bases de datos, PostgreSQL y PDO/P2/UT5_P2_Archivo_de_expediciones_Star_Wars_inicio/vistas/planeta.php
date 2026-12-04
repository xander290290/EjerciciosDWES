<?php

use function Archivo\Soporte\h;

$seccion = 'planetas';
require __DIR__ . '/cabecera.php';
$planeta = $datos['planeta'];
?>
<section class="panel" aria-labelledby="titulo-bases">
    <h2 id="titulo-bases">Bases registradas</h2>
    <?php if ($datos['bases'] === []): ?>
        <p class="vacio">Este planeta no tiene bases registradas.</p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($datos['bases'] as $base): ?>
                <li><?= h($base['nombre']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<p class="acciones bloque-separado">
    <a class="boton secundario" href="/planetas.php">Volver a planetas</a>
    <a href="/expediciones.php?planeta=<?= h($planeta['id']) ?>">Expediciones que salen de <?= h($planeta['nombre']) ?></a>
</p>
<?php require __DIR__ . '/pie.php'; ?>
