<?php

/*
 * Listado común. Antes de cargarla, la vista de la sección define:
 *   $seccion  clave de la sección (planetas, bases...).
 *   $catalogo registros (filas con id y nombre), alta (texto del enlace), vacio (mensaje),
 *             detalle (opcional: clave de la fila que se muestra junto al nombre) y
 *             busqueda (opcional: texto buscado; si existe se muestra el buscador).
 */

use Archivo\Seguridad\Acceso;
use function Archivo\Soporte\h;

require __DIR__ . '/../cabecera.php';
?>
<?php if (Acceso::esGestor()): ?>
    <p class="barra-contenido">
        <a class="boton" href="/<?= h($seccion) ?>.php?accion=nueva"><?= h($catalogo['alta']) ?></a>
    </p>
<?php endif; ?>

<?php if (array_key_exists('busqueda', $catalogo)): ?>
    <form class="campos bloque-separado" action="/<?= h($seccion) ?>.php" method="get" role="search">
        <label>
            Nombre
            <input type="search" name="nombre" maxlength="80" value="<?= h($catalogo['busqueda']) ?>">
        </label>
        <button type="submit">Buscar</button>
    </form>
<?php endif; ?>

<section class="panel">
    <?php if ($catalogo['registros'] === []): ?>
        <p class="vacio"><?= h($catalogo['vacio']) ?></p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($catalogo['registros'] as $registro): ?>
                <li>
                    <a href="/<?= h($seccion) ?>.php?id=<?= h($registro['id']) ?>"><?= h($registro['nombre']) ?></a>
                    <?php if (isset($catalogo['detalle'])): ?>
                        <span>· <?= h($registro[$catalogo['detalle']]) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../pie.php'; ?>
