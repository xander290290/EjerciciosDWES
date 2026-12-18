<?php

$seccion = 'bases';
$base = $datos['base'];
$catalogo = [
    'registro' => $base,
    'campos' => [
        ['Nombre', $base['nombre'], null],
        ['ID', $base['id'], null],
        ['Planeta', $base['planeta'], '/planetas.php?id=' . $base['planeta_id']],
    ],
];
require __DIR__ . '/../catalogo/ficha.php';
