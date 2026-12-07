<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Exception\LibroNoDisponibleException;
use App\Model\Libro;
use App\Repository\ArrayLibroRepository;
use App\Service\CatalogoService;
function mostrarCatalogo(array $libros): void
{
    if ($libros === []) {
        echo 'Sin resultados' . PHP_EOL;
        return;
    }
    foreach ($libros as $libro) {
        echo $libro->titulo() . PHP_EOL;
    }
}
$libros = [
    new Libro(10, 'Dune', 412, true),
    new Libro(20, 'Solaris', 216, false),
    new Libro(30, 'Dracula', 418, true),
    new Libro(40, 'El Hobbit', 310, true),
];
$repositorio = new ArrayLibroRepository($libros);
$servicio = new CatalogoService($repositorio);
mostrarCatalogo($servicio->buscarDisponibles('', 500));
mostrarCatalogo($servicio->buscarDisponibles('  DR  ', 500));
mostrarCatalogo($servicio->buscarDisponibles('xyz', 500));
$servicio->prestarPorId(10);
try {
    $servicio->prestarPorId(10);
} catch (LibroNoDisponibleException $error) {
    echo $error->getMessage() . PHP_EOL;
}
mostrarCatalogo($servicio->buscarDisponibles('', 500));
$servicio->devolverPorId(10);
mostrarCatalogo($servicio->buscarDisponibles('', 500));
try {
    $servicio->prestarPorId(99);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage() . PHP_EOL;
}
try {
    $servicio->buscarDisponibles('', 0);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage() . PHP_EOL;
}
