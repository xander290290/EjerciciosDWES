<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos.php';
require_once __DIR__ . '/../src/funciones.php';

$filtros = filtros($_GET);
$filas = seleccionar(talleres(), $filtros, dia('2027-01-20'));

header('Content-Type: application/json; charset=utf-8');
echo json_encode(resumen($filas), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
