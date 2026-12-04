<?php

use function Archivo\Soporte\h;

$seccion = 'planetas';
require __DIR__ . '/cabecera.php';
?>
<?php if ($datos['planetas'] === []): ?>
    <p class="vacio">No hay planetas registrados.</p>
<?php else: ?>
    <section class="panel" aria-label="Listado de planetas">
        <ul class="lista-registros">
            <?php foreach ($datos['planetas'] as $planeta): ?>
                <li><a href="/planeta.php?id=<?= h($planeta['id']) ?>"><?= h($planeta['nombre']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
