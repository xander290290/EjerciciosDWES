<?php
final class Libro {
    public string $titulo = 'Solaris';
    public int $paginas = 216;
    public bool $disponible = true;
}
$libro = new Libro();
echo $libro->titulo . PHP_EOL;
$libro->titulo = 'otro titulo';
echo $libro->titulo;
