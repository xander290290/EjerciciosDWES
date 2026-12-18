<?php

$seccion = 'facciones';
$registro = $datos['faccion'];
$catalogo = [
    'registro' => $registro,
    'campos' => [
        ['Nombre', $registro['nombre'], null],
        ['ID', $registro['id'], null],
    ],
];
require __DIR__ . '/../catalogo/ficha.php';
