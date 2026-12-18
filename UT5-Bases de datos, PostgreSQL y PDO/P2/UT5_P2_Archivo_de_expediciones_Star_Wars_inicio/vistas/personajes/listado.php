<?php

$seccion = 'personajes';
$catalogo = [
    'registros' => $datos['personajes'],
    'alta' => 'Alta de personaje',
    'vacio' => $datos['nombre'] === ''
        ? 'No hay personajes registrados.'
        : 'Ningún personaje coincide con «' . $datos['nombre'] . '».',
    'busqueda' => $datos['nombre'],
];
require __DIR__ . '/../catalogo/listado.php';
