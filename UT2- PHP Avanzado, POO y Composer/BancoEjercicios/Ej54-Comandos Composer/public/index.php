<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Model\Libro;
use App\Model\Revista;
$recursos = [
    new Libro('Dune'),
    new Revista('Ciencia'),
    new Revista('Historia'),
];
foreach ($recursos as $recurso) {
    echo $recurso->tipo() . ': ' . $recurso->titulo() . PHP_EOL;
}
