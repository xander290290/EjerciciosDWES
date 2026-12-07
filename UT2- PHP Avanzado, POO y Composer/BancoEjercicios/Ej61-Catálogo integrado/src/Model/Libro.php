<?php
namespace App\Model;
final class Libro
{
    private bool $disponible;
    public function __construct(
        private int $id,
        private string $titulo,
        private int $paginas,
        bool $disponible = true
    ) {
        if ($id <= 0) {
            throw new \InvalidArgumentException('El id debe ser positivo');
        }
        if (trim($titulo) === '') {
            throw new \InvalidArgumentException('El titulo no puede estar vacio');
        }
        if ($paginas <= 0) {
            throw new \InvalidArgumentException('Las paginas deben ser positivas');
        }
        $this->disponible = $disponible;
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
            throw new \App\Exception\LibroNoDisponibleException(
                'El libro "' . $this->titulo . '" no esta disponible'
            );
        }
        $this->disponible = false;
    }
    public function devolver(): void
    {
        $this->disponible = true;
    }
}
