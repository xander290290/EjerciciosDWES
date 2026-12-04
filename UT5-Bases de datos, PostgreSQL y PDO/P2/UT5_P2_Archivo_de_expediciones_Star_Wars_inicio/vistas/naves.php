<?php

use function Archivo\Soporte\h;

$seccion = 'naves';
require __DIR__ . '/cabecera.php';
?>
<?php if ($datos['gestor']): ?>
    <div class="barra-contenido">
        <a class="boton" href="/nave-formulario.php">Nueva nave</a>
    </div>
<?php endif; ?>

<?php if ($datos['naves'] === []): ?>
    <p class="vacio">No hay naves en el catálogo.</p>
<?php else: ?>
    <div class="tabla">
        <table>
            <thead>
            <tr>
                <th scope="col">Nave</th>
                <?php if ($datos['gestor']): ?>
                    <th scope="col">Gestión</th>
                <?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($datos['naves'] as $nave): ?>
                <tr>
                    <td><?= h($nave['nombre']) ?></td>
                    <?php if ($datos['gestor']): ?>
                        <td>
                            <div class="acciones">
                                <a class="boton secundario" href="/nave-formulario.php?id=<?= h($nave['id']) ?>">Editar</a>
                                <form action="/nave-borrar.php" method="post">
                                    <input type="hidden" name="id" value="<?= h($nave['id']) ?>">
                                    <button class="boton-peligro" type="submit">Borrar</button>
                                </form>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
