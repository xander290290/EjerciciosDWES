<?php
namespace App\Service;
use App\Contract\LibroRepository;
use App\Model\Libro;
final class CatalogoService
{
    public function __construct(private LibroRepository $repositorio)
    {
    }
    public function disponibles(): array
    {
        return array_filter(
            $this->repositorio->todos(),
            fn (Libro $libro): bool => $libro->estaDisponible()
        );
    }
    public function titulosDisponibles(): array
    {
        return array_map(
            fn (Libro $libro): string => $libro->titulo(),
            $this->disponibles()
        );
    }
    public function prestarPorId(int $id): void
    {
        $libro = $this->repositorio->buscarPorId($id);
        if ($libro === null) {
            throw new \InvalidArgumentException('Libro no encontrado: ' . $id);
        }
        $libro->prestar();
    }
}
