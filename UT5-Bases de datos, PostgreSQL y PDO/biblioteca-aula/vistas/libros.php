<?php

use function \App\Soporte\e;

?>

<h2>Crear Libros</h2>

<?php if ($error !== null): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <label for="titulo">Título</label>
    <input id="titulo" name="titulo" required maxlength="300">

    <label for="autor_id">Autor</label>
    <select id="autor_id" name="autor_id">
        <?php foreach ($autores as $id => $nombre): ?>
            <option value="<?= $id ?>"><?= e($nombre) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="genero_id">Género</label>
    <select id="genero_id" name="genero_id">
        <?php foreach ($generos as $id => $nombre): ?>
            <option value="<?= $id ?>"><?= e($nombre) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="paginas">Páginas</label>
    <input id="paginas" name="paginas" type="number" min="1" max="10000" required>

    <label><input type="checkbox" name="disponible" checked> Disponible</label>

    <button>Crear libro</button>
</form>
