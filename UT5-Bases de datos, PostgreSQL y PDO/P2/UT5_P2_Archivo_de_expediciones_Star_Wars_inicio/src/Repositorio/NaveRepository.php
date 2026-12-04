<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;
use PDOException;

final class NaveRepository
{
    private const RESTRICCION = '23001';

    private const CLAVE_FORANEA = '23503';

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM naves ORDER BY nombre, id')->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre FROM naves WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function crear(string $nombre): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO naves (nombre) VALUES (:nombre) RETURNING id');
        $stmt->execute(['nombre' => $nombre]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, string $nombre): bool
    {
        $stmt = $this->pdo->prepare('UPDATE naves SET nombre = :nombre WHERE id = :id');
        $stmt->bindValue(':nombre', $nombre);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM naves WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        try {
            $stmt->execute();
        } catch (PDOException $e) {
            if (in_array($e->getCode(), [self::RESTRICCION, self::CLAVE_FORANEA], true)) {
                throw new NaveEnUsoException('La nave figura en una expedición.', 0, $e);
            }
            throw $e;
        }

        return $stmt->rowCount() === 1;
    }
}
