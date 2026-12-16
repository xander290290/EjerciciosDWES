<?php
use function Parque\Soporte\h;
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rutas del parque</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
<main>
    <h1>Rutas del parque</h1>
    <?php if ($aviso !== null): ?>
        <p role="status"><?= h($aviso) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= h($token) ?>">
        <input type="hidden" name="accion" value="preferencia">
        <label for="vista">Vista</label>
        <select id="vista" name="vista">
            <option value="detalle"<?= $modo === 'detalle' ? ' selected' : '' ?>>Detalle</option>
            <option value="resumen"<?= $modo === 'resumen' ? ' selected' : '' ?>>Resumen</option>
        </select>
        <button>Aplicar vista</button>
    </form>
    <h2>Catálogo</h2>
    <ul>
        <?php foreach ($rutas as $id => $ruta): ?>
            <li>
                <?= h($ruta['nombre']) ?>
                <?php if ($modo === 'detalle'): ?>
                    <span>(<?= h($ruta['distancia']) ?>)</span>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= h($token) ?>">
                    <input type="hidden" name="accion" value="guardar">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button aria-label="Guardar <?= h($ruta['nombre']) ?>">Guardar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
    <h2>Rutas guardadas</h2>
    <ul id="guardadas">
        <?php foreach ($guardadas as $id): ?>
            <li><?= h($rutas[$id]['nombre']) ?></li>
        <?php endforeach; ?>
    </ul>
</main>
</body>
</html>
