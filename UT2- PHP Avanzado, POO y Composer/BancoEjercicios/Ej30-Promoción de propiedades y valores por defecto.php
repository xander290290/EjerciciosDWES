<?php
final class Libro {
    public function __construct(
        public string $titulo,
        public bool $disponible = true
    ){}
}
$libro1 = new Libro('Dune');
$libro2 = new Libro('Solaris',false);
echo $libro1->titulo . ' ' . $libro1->disponible . PHP_EOL;
echo $libro2->titulo . ' ' . $libro2->disponible;
