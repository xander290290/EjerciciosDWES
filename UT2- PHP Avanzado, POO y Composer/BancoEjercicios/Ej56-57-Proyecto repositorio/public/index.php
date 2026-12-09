<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Exception\LibroNoDisponibleException;
use App\Model\Libro;
use App\Repository\ArrayLibroRepository;
use App\Service\CatalogoService;
$libros = [
    new Libro(10, 'Dune', true),
    new Libro(20, 'Solaris', false),
    new Libro(30, 'Dracula', true),
];
$repositorio = new ArrayLibroRepository($libros);
$servicio = new CatalogoService($repositorio);
echo 'Disponibles: ' . implode(', ', $servicio->titulosDisponibles()) . PHP_EOL;
$servicio->prestarPorId(10);
echo 'Disponibles: ' . implode(', ', $servicio->titulosDisponibles()) . PHP_EOL;
echo 'Dune disponible: ' . ($libros[0]->estaDisponible() ? 'si' : 'no') . PHP_EOL;
try {
    $servicio->prestarPorId(10);
} catch (LibroNoDisponibleException $error) {
    echo $error->getMessage() . PHP_EOL;
}
try {
    $servicio->prestarPorId(99);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage() . PHP_EOL;
}
echo 'Disponibles finales: ' . implode(', ', $servicio->titulosDisponibles()) . PHP_EOL;
