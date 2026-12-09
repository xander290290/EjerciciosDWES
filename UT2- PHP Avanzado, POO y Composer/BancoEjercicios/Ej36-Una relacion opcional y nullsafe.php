<?php
class Autor {
    public function __construct(public string $nombre){}
}
final class Libro {
    public function __construct(
        public string $titulo,
        public ?Autor $autor = null
    ){}
}
$conAutor = new Libro('Dune', new Autor('Frak Herbert'));
$sinAutor = new Libro('Relato anÃ³nimo');
echo $conAutor->titulo . ' . ' . $conAutor->autor?->nombre . PHP_EOL; 
echo $sinAutor->titulo . ' . ' . ($sinAutor->autor?->nombre?? 'Sin autor'); 
