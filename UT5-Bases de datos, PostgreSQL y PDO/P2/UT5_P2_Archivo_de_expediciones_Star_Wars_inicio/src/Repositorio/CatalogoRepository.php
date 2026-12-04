<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class CatalogoRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function planetas(): array
    {
        return $this->pares('SELECT id, nombre FROM planetas ORDER BY id');
    }

    public function facciones(): array
    {
        return $this->pares('SELECT id, nombre FROM facciones ORDER BY id');
    }

    public function naves(): array
    {
        return $this->pares('SELECT id, nombre FROM naves ORDER BY nombre, id');
    }

    public function basesConPlaneta(): array
    {
        return $this->pares(
            "SELECT b.id, b.nombre || ' (' || p.nombre || ')'
               FROM bases b
               JOIN planetas p ON p.id = b.planeta_id
              ORDER BY b.id"
        );
    }

    public function personajes(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM personajes ORDER BY id')->fetchAll();
    }

    private function pares(string $sql): array
    {
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
