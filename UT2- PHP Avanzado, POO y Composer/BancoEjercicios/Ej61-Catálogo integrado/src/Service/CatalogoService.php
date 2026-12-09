<?php
namespace App\Service;
use App\Contract\LibroRepository;
use App\Model\Libro;
final class CatalogoService
{
    public function __construct(private LibroRepository $repositorio)
    {
    }
    public function prestarPorId(int $id): void
    {
        $libro = $this->repositorio->buscarPorId($id);
        if ($libro === null) {
            throw new \InvalidArgumentException('Libro no encontrado: ' . $id);
        }
        $libro->prestar();
    }
    public function devolverPorId(int $id): void
    {
        $libro = $this->repositorio->buscarPorId($id);
        if ($libro === null) {
            throw new \InvalidArgumentException('Libro no encontrado: ' . $id);
        }
        $libro->devolver();
    }
    public function buscarDisponibles(string $texto, int $maximo): array
    {
        if ($maximo < 1) {
            throw new \InvalidArgumentException('El maximo debe ser al menos 1');
        }
        $texto = mb_strtolower(trim($texto), 'UTF-8');
        $resultado = array_filter(
            $this->repositorio->todos(),
            fn (Libro $libro): bool =>
                $libro->estaDisponible()
                && str_contains(mb_strtolower($libro->titulo(), 'UTF-8'), $texto)
                && $libro->paginas() <= $maximo
        );
        usort(
            $resultado,
            fn (Libro $a, Libro $b): int =>
                $a->paginas() <=> $b->paginas()
        );
        return $resultado;
    }
}
