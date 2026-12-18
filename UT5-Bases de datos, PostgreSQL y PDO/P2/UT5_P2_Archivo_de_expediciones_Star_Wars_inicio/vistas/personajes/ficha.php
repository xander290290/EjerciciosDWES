<?php

$seccion = 'personajes';
$registro = $datos['personaje'];
$catalogo = [
    'registro' => $registro,
    'campos' => [
        ['Nombre', $registro['nombre'], null],
        ['ID', $registro['id'], null],
    ],
];
require __DIR__ . '/../catalogo/ficha.php';
