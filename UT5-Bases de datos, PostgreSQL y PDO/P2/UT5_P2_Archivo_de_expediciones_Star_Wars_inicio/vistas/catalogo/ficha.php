<?php

/*
 * Ficha común. Antes de cargarla, la vista de la sección define:
 *   $seccion  clave de la sección.
 *   $catalogo registro (fila con id y nombre), campos (lista de [etiqueta, valor, enlace|null])
 *             y relacionados (opcional: titulo, filas, seccion y vacio).
 */

use Archivo\Seguridad\Acceso;
use function Archivo\Soporte\h;

require __DIR__ . '/../cabecera.php';
$registro = $catalogo['registro'];
?>
<section class="panel">
    <dl class="ficha-datos">
        <?php foreach ($catalogo['campos'] as [$etiqueta, $valor, $enlace]): ?>
            <div>
                <dt><?= h($etiqueta) ?></dt>
                <dd>
                    <?php if ($enlace !== null): ?>
                        <a href="<?= h($enlace) ?>"><?= h($valor) ?></a>
                    <?php else: ?>
                        <?= h($valor) ?>
                    <?php endif; ?>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<?php if (isset($catalogo['relacionados'])): ?>
    <?php $relacionados = $catalogo['relacionados']; ?>
    <section class="panel bloque-separado">
        <h2><?= h($relacionados['titulo']) ?></h2>
        <?php if ($relacionados['filas'] === []): ?>
            <p class="vacio"><?= h($relacionados['vacio']) ?></p>
        <?php else: ?>
            <ul class="lista-registros">
                <?php foreach ($relacionados['filas'] as $fila): ?>
                    <li><a href="/<?= h($relacionados['seccion']) ?>.php?id=<?= h($fila['id']) ?>"><?= h($fila['nombre']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php endif; ?>

<div class="acciones bloque-separado">
    <a class="boton secundario" href="/<?= h($seccion) ?>.php">Volver al listado</a>
    <?php if (Acceso::esGestor()): ?>
        <a class="boton" href="/<?= h($seccion) ?>.php?accion=editar&amp;id=<?= h($registro['id']) ?>">Editar</a>
        <form action="/<?= h($seccion) ?>.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($registro['id']) ?>">
            <button class="boton-peligro" type="submit">Borrar</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../pie.php'; ?>
