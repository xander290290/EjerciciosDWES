<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos.php';
require_once __DIR__ . '/../src/funciones.php';

$filtros = filtros($_GET);
$filas = seleccionar(talleres(), $filtros, dia('2027-01-20'));
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Agenda de talleres</title></head>
<body>
<main>
    <h1>Agenda de talleres</h1>
    <form method="get" action="index.php">
        <label>Categoría <select name="categoria">
            <option value="todas" <?= $filtros['categoria'] === 'todas' ? 'selected' : '' ?>>Todas</option>
            <option value="foto" <?= $filtros['categoria'] === 'foto' ? 'selected' : '' ?>>Fotografía</option>
            <option value="audio" <?= $filtros['categoria'] === 'audio' ? 'selected' : '' ?>>Audio</option>
        </select></label>
        <label>Buscar por título o sala <input name="q" value="<?= h($filtros['q']) ?>"></label>
        <label>Solo abiertos <input type="checkbox" name="solo" value="1" <?= $filtros['solo'] === '1' ? 'checked' : '' ?>></label>
        <label>Orden <select name="orden">
            <option value="fecha" <?= $filtros['orden'] === 'fecha' ? 'selected' : '' ?>>Fecha</option>
            <option value="precio" <?= $filtros['orden'] === 'precio' ? 'selected' : '' ?>>Precio</option>
        </select></label>
        <button>Consultar</button>
    </form>
    <p>Resultados: <?= count($filas) ?></p>
    <?php if ($filas === []): ?>
        <p>No hay talleres que coincidan.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($filas as $fila): ?>
            <?php // B3. Conserva los filtros al abrir la ficha. ?>
            <?php $enlace = 'taller.php?' . http_build_query(['id' => $fila['id']] + $filtros); ?>
            <li><a href="<?= h($enlace) ?>"><?= h($fila['titulo']) ?></a>
                · <?= h($fila['fecha']) ?> · <?= h(euros($fila['precio'])) ?>
                · <?= h($fila['sala']) ?> · <?= h($fila['estado']) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
