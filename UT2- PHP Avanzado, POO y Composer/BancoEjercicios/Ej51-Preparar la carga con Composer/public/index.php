<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Model\Autor;
use App\Model\Libro;
use App\Model\Categoria;
use App\Importacion\Libro as LibroImportado;
$dune = new Libro('Dune', new Autor('Frank Herbert'));
echo $dune->ficha() . PHP_EOL;
$hobbit = new LibroImportado('El Hobbit');
echo $hobbit->titulo() . PHP_EOL;
$categoria = new Categoria('Ciencia ficcion');
echo $categoria->nombre() . PHP_EOL;
