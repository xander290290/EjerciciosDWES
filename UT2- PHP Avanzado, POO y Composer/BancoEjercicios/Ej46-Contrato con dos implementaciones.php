<?php
final class Libro
{
    public function __construct(private int $id, private string $titulo)
    {
    }
    public function id(): int
    {
        return $this->id;
    }
    public function titulo(): string
    {
        return $this->titulo;
    }
}
interface LibroRepository
{
    public function todos(): array;
}
final class ArrayLibroRepository implements LibroRepository
{
    public function __construct(private array $libros)
    {
    }
    public function todos(): array
    {
        return $this->libros;
    }
}
final class CatalogoDemostracionRepository implements LibroRepository
{
    public function todos(): array
    {
        return [
            new Libro(10, 'Dune'),
            new Libro(20, 'Solaris'),
        ];
    }
}
function mostrarCatalogo(LibroRepository $repositorio): void
{
    $libros = $repositorio->todos();
    foreach ($libros as $libro) {
        echo $libro->id() . ' - ' . $libro->titulo() . PHP_EOL;
    }
    echo 'Total: ' . count($libros) . ' libros' . PHP_EOL;
    if ($libros === []) {
        echo 'Catalogo vacio' . PHP_EOL;
    }
}
mostrarCatalogo(new CatalogoDemostracionRepository());
mostrarCatalogo(new ArrayLibroRepository([
    new Libro(30, 'Dracula'),
    new Libro(40, 'El Hobbit'),
]));
mostrarCatalogo(new ArrayLibroRepository([]));
