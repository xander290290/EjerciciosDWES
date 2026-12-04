<?php

use function App\Soporte\e;

?>
<h2>Gestión del catálogo</h2>

<?php if ($libros === []): ?>
    <p>No hay libros.</p>
<?php else: ?>
    <table class="gestion">
        <thead>
            <tr><th>ID</th><th>Título y páginas</th><th>Autor</th><th>Género</th><th>Disponible</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?= $libro->id ?></td>
                <td>
                    <form method="post" action="libro-editar.php">
                        <input type="hidden" name="id" value="<?= $libro->id ?>">
                        <input name="titulo" value="<?= e($libro->titulo) ?>" required maxlength="300">
                        <input name="paginas" type="number" min="1" max="10000" value="<?= $libro->paginas ?>" required>
                        <button>Guardar</button>
                    </form>
                </td>
                <td><?= e($autores[$libro->autorId] ?? '?') ?></td>
                <td><?= e($generos[$libro->generoId] ?? '?') ?></td>
                <td><?= $libro->disponible ? 'Sí' : 'No' ?></td>
                <td>
                    <form method="post" action="libro-eliminar.php">
                        <input type="hidden" name="id" value="<?= $libro->id ?>">
                        <button>Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
