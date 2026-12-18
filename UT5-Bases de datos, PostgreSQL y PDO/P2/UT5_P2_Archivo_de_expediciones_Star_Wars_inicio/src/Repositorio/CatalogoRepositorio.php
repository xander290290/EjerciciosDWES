<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

/**
 * Operaciones comunes de los catálogos que solo guardan id y nombre.
 * Cada subclase indica su tabla en la constante TABLA (valor fijo, nunca recibido del usuario).
 */
abstract class CatalogoRepositorio implements Repositorio
{
    protected const TABLA = '';

    public function __construct(protected readonly PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM ' . static::TABLA . ' ORDER BY id')->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre FROM ' . static::TABLA . ' WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO ' . static::TABLA . ' (nombre) VALUES (:nombre) RETURNING id');
        $stmt->execute(['nombre' => $datos['nombre']]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->pdo->prepare('UPDATE ' . static::TABLA . ' SET nombre = :nombre WHERE id = :id');
        $stmt->execute(['nombre' => $datos['nombre'], 'id' => $id]);

        return $stmt->rowCount() === 1;
    }

    public function borrar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM ' . static::TABLA . ' WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
