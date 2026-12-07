<?php
require_once __DIR__ . '/../src/Model/Autor.php';
require_once __DIR__ . '/../src/Model/Libro.php';
require_once __DIR__ . '/../src/Importacion/Libro.php';
use App\Model\Autor;
use App\Model\Libro;
use App\Importacion\Libro as LibroImportado;
$dune = new Libro('Dune', new Autor('Frank Herbert'));
echo $dune->ficha() . PHP_EOL;
$hobbit = new LibroImportado('El Hobbit');
echo $hobbit->titulo() . PHP_EOL;
