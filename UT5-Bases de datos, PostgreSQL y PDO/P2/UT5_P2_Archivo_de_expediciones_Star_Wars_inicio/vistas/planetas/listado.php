<?php

$seccion = 'planetas';
$catalogo = [
    'registros' => $datos['planetas'],
    'alta' => 'Alta de planeta',
    'vacio' => 'No hay planetas registrados.',
];
require __DIR__ . '/../catalogo/listado.php';
