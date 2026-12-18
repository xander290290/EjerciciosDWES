<?php

$seccion = 'naves';
$catalogo = [
    'registros' => $datos['naves'],
    'alta' => 'Alta de nave',
    'vacio' => 'No hay naves registradas.',
];
require __DIR__ . '/../catalogo/listado.php';
