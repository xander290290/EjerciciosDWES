<?php

$seccion = 'bases';
$catalogo = [
    'registro' => $datos['base'],
    'etiqueta' => 'Nombre de la base',
    'selector' => [
        'nombre' => 'planeta_id',
        'etiqueta' => 'Planeta',
        'opciones' => $datos['planetas'],
        'seleccionado' => $datos['base']['planeta_id'] ?? '',
    ],
];
require __DIR__ . '/../catalogo/formulario.php';
