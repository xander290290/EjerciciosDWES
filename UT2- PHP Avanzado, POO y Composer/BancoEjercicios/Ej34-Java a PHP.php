<?php
final class Libro {
    public function __construct(
        public string $titulo,
        public bool $disponible = true
    ){}
    public function prestar() : void {
        $this->disponible = false;
    }
}
$libro = new Libro('Dune');
var_dump($libro->disponible);
$libro->prestar();
var_dump($libro->disponible);
