<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

/**
 * Operaciones que el controlador común espera de cada repositorio de sección.
 */
interface Repositorio
{
    public function listar(): array;

    public function buscar(int $id): ?array;

    public function crear(array $datos): int;

    public function actualizar(int $id, array $datos): bool;

    public function borrar(int $id): bool;
}
