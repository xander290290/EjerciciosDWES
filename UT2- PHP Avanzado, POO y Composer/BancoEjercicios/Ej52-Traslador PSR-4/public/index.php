<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Model\Libro;
use App\Model\Personas\Autor;
use App\Service\CatalogoService;
$libros = [
    new Libro('Dune', new Autor('Frank Herbert')),
    new Libro('Solaris', new Autor('Stanislaw Lem')),
];
$servicio = new CatalogoService($libros);
foreach ($servicio->fichas() as $ficha) {
    echo $ficha . PHP_EOL;
}
foreach ((new CatalogoService([]))->fichas() as $ficha) {
    echo $ficha . PHP_EOL;
}
