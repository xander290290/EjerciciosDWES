<?php
final class Libro{
    public function __construct(
        public string $titulo = 'Dune',
        public int $paginas = 412
    ){}
    public function ficha() : string {
        return $this->titulo . ' - ' . $this->paginas;
    }
    public function mostrarFicha() : void {
        echo $this->ficha();
    }
};
$libro = new Libro();
$libro->mostrarFicha();
