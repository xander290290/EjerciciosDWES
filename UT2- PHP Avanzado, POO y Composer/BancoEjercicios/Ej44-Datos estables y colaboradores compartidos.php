<?php
final class Autor
{
    public readonly string $nombre;
    public readonly string $codigo;
    public function __construct(string $nombre, string $codigo)
    {
        $this->nombre = $nombre;
        $this->codigo = $codigo;
    }
}
final class Categoria
{
    private string $nombre;
    public function __construct(string $nombre)
    {
        $this->renombrar($nombre);
    }
    public function nombre(): string
    {
        return $this->nombre;
    }
    public function renombrar(string $nombre): void
    {
        $nombre = trim($nombre);
        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre no puede estar vacio');
        }
        $this->nombre = $nombre;
    }
}
final class Libro
{
    private string $titulo;
    public readonly Autor $autor;
    public readonly Categoria $categoria;
    public function __construct(string $titulo, Autor $autor, Categoria $categoria)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->categoria = $categoria;
    }
    public function ficha(): string
    {
        return $this->titulo . ' - ' . $this->autor->nombre . ' - ' . $this->categoria->nombre();
    }
}
$autor = new Autor('Frank Herbert', 'AUT-01');
$categoria = new Categoria('Ciencia ficcion');
$dune = new Libro('Dune', $autor, $categoria);
$messias = new Libro('El messias de Dune', $autor, $categoria);
echo $dune->ficha() . PHP_EOL;
echo $messias->ficha() . PHP_EOL;
$categoria->renombrar('Narrativa');
echo $dune->ficha() . PHP_EOL;
echo $messias->ficha() . PHP_EOL;
