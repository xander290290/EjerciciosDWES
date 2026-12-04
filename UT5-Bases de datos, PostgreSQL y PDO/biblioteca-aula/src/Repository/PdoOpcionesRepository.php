<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class PdoOpcionesRepository
{
    public function __construct(private PDO $pdo) {}

    public function autores(): array
    {
        return $this->pdo
            ->query('SELECT id, nombre FROM autores ORDER BY nombre')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function generos(): array
    {
        return $this->pdo
            ->query('SELECT id, nombre FROM generos ORDER BY nombre')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
