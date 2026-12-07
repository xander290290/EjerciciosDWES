<?php
final class LibroNoDisponibleException extends RuntimeException
{
}
final class Libro
{
    private bool $disponible = true;
    public function __construct(private string $titulo)
    {
        if (trim($titulo) === '') {
            throw new InvalidArgumentException('El titulo no puede estar vacio');
        }
    }
    public function titulo(): string
    {
        return $this->titulo;
    }
    public function estaDisponible(): bool
    {
        return $this->disponible;
    }
    public function prestar(): void
    {
        if (!$this->disponible) {
            throw new LibroNoDisponibleException('El libro "' . $this->titulo . '" no esta disponible');
        }
        $this->disponible = false;
    }
    public function devolver(): void
    {
        $this->disponible = true;
    }
}
$dune = new Libro('Dune');
$dune->prestar();
try {
    $dune->prestar();
} catch (LibroNoDisponibleException $error) {
    echo $error->getMessage() . PHP_EOL;
}
echo 'Disponible: ' . ($dune->estaDisponible() ? 'si' : 'no') . PHP_EOL;
$dune->devolver();
$dune->prestar();
echo 'Prestado correctamente: ' . ($dune->estaDisponible() ? 'no' : 'si') . PHP_EOL;
try {
    new Libro('   ');
} catch (InvalidArgumentException $error) {
    echo $error->getMessage() . PHP_EOL;
}
