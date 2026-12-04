<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Libro;
use App\Model\NuevoLibro;

interface LibroRepository
{
    public function buscarPorId(int $id): ?Libro;

    public function buscarTodos(): array;

    public function guardar(NuevoLibro $datos): int;

    public function actualizar(int $id, string $titulo, int $paginas): bool;

    public function eliminar(int $id): bool;
}
