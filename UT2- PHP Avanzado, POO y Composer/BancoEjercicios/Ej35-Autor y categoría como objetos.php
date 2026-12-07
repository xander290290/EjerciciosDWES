<?php
class Autor {
    public function __construct(public string $nombre){}
}
class Categoria {
    public function __construct(public string $nombre){}
}
class Libro {
    public function __construct(
        public string $nombre,
        public Autor $autor,
        public Categoria $categoria
    ){}
}
$autor = new Autor('Frank Herbert');
$categoria = new Categoria('Ciencia ficciÃ³n');
$libro = new Libro('Dune', $autor, $categoria);
echo $libro->titulo . PHP_EOL;
echo $libro->autor->nombre . PHP_EOL;
echo $libro->categoria->nombre . PHP_EOL;
