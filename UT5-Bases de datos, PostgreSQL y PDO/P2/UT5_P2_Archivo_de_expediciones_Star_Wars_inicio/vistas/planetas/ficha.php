<?php

$seccion = 'planetas';
$planeta = $datos['planeta'];
$catalogo = [
    'registro' => $planeta,
    'campos' => [
        ['Nombre', $planeta['nombre'], null],
        ['ID', $planeta['id'], null],
    ],
    'relacionados' => [
        'titulo' => 'Bases en este planeta',
        'filas' => $datos['bases'],
        'seccion' => 'bases',
        'vacio' => 'Este planeta no tiene bases registradas.',
    ],
];
require __DIR__ . '/../catalogo/ficha.php';
