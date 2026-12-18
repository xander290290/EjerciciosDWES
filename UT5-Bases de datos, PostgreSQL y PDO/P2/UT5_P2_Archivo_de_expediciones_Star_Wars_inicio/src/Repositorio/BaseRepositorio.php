<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class BaseRepositorio implements Repositorio
{
    private const CONSULTA = 'SELECT b.id, b.nombre, b.planeta_id, p.nombre AS planeta
                                FROM bases b
                                JOIN planetas p ON p.id = b.planeta_id';

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query(self::CONSULTA . ' ORDER BY b.id')->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->pdo->prepare(self::CONSULTA . ' WHERE b.id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function listarPorPlaneta(int $planetaId): array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre FROM bases WHERE planeta_id = :planeta ORDER BY id');
        $stmt->execute(['planeta' => $planetaId]);

        return $stmt->fetchAll();
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO bases (nombre, planeta_id) VALUES (:nombre, :planeta) RETURNING id'
        );
        $stmt->execute(['nombre' => $datos['nombre'], 'planeta' => $datos['planeta_id']]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->pdo->prepare('UPDATE bases SET nombre = :nombre, planeta_id = :planeta WHERE id = :id');
        $stmt->execute(['nombre' => $datos['nombre'], 'planeta' => $datos['planeta_id'], 'id' => $id]);

        return $stmt->rowCount() === 1;
    }

    public function borrar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM bases WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
