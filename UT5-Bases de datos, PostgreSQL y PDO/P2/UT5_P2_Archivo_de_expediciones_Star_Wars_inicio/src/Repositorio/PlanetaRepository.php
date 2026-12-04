<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class PlanetaRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM planetas ORDER BY id')->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre FROM planetas WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function listarBases(int $planetaId): array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre FROM bases WHERE planeta_id = :planeta ORDER BY nombre');
        $stmt->execute(['planeta' => $planetaId]);

        return $stmt->fetchAll();
    }
}
