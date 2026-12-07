<?php
final class Libro
{
    private int $id;
    private string $titulo;
    private int $paginas;
    private bool $disponible = true;
    public function __construct(int $id, string $titulo, int $paginas)
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('El id debe ser positivo');
        }
        $titulo = trim($titulo);
        if ($titulo === '') {
            throw new InvalidArgumentException('El titulo no puede estar vacio');
        }
        if ($paginas <= 0) {
            throw new InvalidArgumentException('El numero de paginas debe ser positivo');
        }
        $this->id = $id;
        $this->titulo = $titulo;
        $this->paginas = $paginas;
    }
    public function id(): int
    {
        return $this->id;
    }
    public function titulo(): string
    {
        return $this->titulo;
    }
    public function paginas(): int
    {
        return $this->paginas;
    }
    public function estaDisponible(): bool
    {
        return $this->disponible;
    }
    public function prestar(): void
    {
        if (!$this->disponible) {
            throw new LogicException('El libro ya esta prestado');
        }
        $this->disponible = false;
    }
    public function devolver(): void
    {
        $this->disponible = true;
    }
}
$dune = new Libro(10, 'Dune', 412);
$solaris = new Libro(20, 'Solaris', 216);
echo $dune->titulo() . ' - ' . $dune->paginas() . ' paginas - ' . ($dune->estaDisponible() ? 'Disponible' : 'Prestado') . PHP_EOL;
echo $solaris->titulo() . ' - ' . $solaris->paginas() . ' paginas - ' . ($solaris->estaDisponible() ? 'Disponible' : 'Prestado') . PHP_EOL;
$dune->prestar();
echo 'Dune: ' . ($dune->estaDisponible() ? 'Disponible' : 'Prestado') . PHP_EOL;
echo 'Solaris: ' . ($solaris->estaDisponible() ? 'Disponible' : 'Prestado') . PHP_EOL;
$dune->devolver();
echo 'Dune: ' . ($dune->estaDisponible() ? 'Disponible' : 'Prestado') . PHP_EOL;
try {
    $dune->prestar();
    $dune->prestar();
} catch (LogicException $error) {
    echo $error->getMessage() . PHP_EOL;
}
echo 'Dune sigue prestado: ' . ($dune->estaDisponible() ? 'no' : 'si') . PHP_EOL;
try {
    new Libro(30, 'Invalido', 0);
} catch (InvalidArgumentException $error) {
    echo 'Rechazo: ' . $error->getMessage() . PHP_EOL;
}
