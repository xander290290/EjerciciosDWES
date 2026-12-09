<?php
final class Categoria
{
    public function __construct(private readonly string $nombre)
    {
    }
}
final class Libro
{
    public readonly Categoria $categoria;
    public function __construct(Categoria $categoria)
    {
        $this->categoria = $categoria;
    }
}
$libro = new Libro(new Categoria('Ciencia ficcion'));
$libro->categoria = new Categoria('Narrativa');
