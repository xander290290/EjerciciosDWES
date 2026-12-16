<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos.php';
require_once __DIR__ . '/../src/funciones.php';

$filtros = filtros($_GET);

date_default_timezone_set('Europe/Madrid');

$hoy = new DateTimeImmutable();
// B3. Distingue entrada inválida, taller inexistente y ficha válida.
if (idDeConsulta($_GET)){
    if(seleccionar(talleres(), $filtros, $hoy));
} else {
    http_response_code(400);
}

$taller = null;
$mensaje = 'Ficha pendiente.';
$estado = null;
$dias = null;
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Ficha del taller</title></head>
<body>
<main>
    <?php // B3. Conserva los filtros al volver al listado. ?>
    <p><a href="<?= h('index.php') ?>">Volver al listado</a></p>
    <?php if ($taller === null): ?>
        <h1><?= h($mensaje) ?></h1>
    <?php else: ?>
        <h1><?= h($taller['titulo']) ?></h1>
        <p><?= h($taller['sala']) ?> · <?= h($taller['fecha']) ?> · <?= h(euros($taller['precio'])) ?></p>
        <p>Código: <?= h(etiqueta($taller['id'], 'T-')) ?></p>
        <p>Inscripción: <?= h($estado) ?></p>
        <?php if ($dias !== null): ?>
            <p>Días para cerrar: <?= $dias ?></p>
        <?php endif; ?>
    <?php endif; ?>
</main>
</body>
</html>
