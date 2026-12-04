<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Libro;
use App\Model\NuevoLibro;
use PDO;

final class PdoLibroRepository implements LibroRepository
{
    private const COLUMNAS = 'id, titulo, autor_id, genero_id, paginas, disponible';

    public function __construct(private PDO $pdo) {}

    public function buscarPorId(int $id): ?Libro
    {
        $stmt = $this->pdo->prepare('SELECT ' . self::COLUMNAS . ' FROM libros WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $this->mapearLibro($fila);
    }

    public function buscarTodos(): array
    {
        $filas = $this->pdo
            ->query('SELECT ' . self::COLUMNAS . ' FROM libros ORDER BY id')
            ->fetchAll();

        return array_map($this->mapearLibro(...), $filas);
    }

    public function guardar(NuevoLibro $datos): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO libros (titulo, autor_id, genero_id, paginas, disponible)
             VALUES (:titulo, :autor, :genero, :paginas, :disponible)
             RETURNING id'
        );

        $stmt->bindValue(':titulo', $datos->titulo);
        $stmt->bindValue(':autor', $datos->autorId, PDO::PARAM_INT);
        $stmt->bindValue(':genero', $datos->generoId, PDO::PARAM_INT);
        $stmt->bindValue(':paginas', $datos->paginas, PDO::PARAM_INT);
        $stmt->bindValue(':disponible', $datos->disponible, PDO::PARAM_BOOL);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, string $titulo, int $paginas): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE libros SET titulo = :titulo, paginas = :paginas WHERE id = :id'
        );
        $stmt->bindValue(':titulo', $titulo);
        $stmt->bindValue(':paginas', $paginas, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM libros WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() === 1;
    }

    private function mapearLibro(array $fila): Libro
    {
        return new Libro(
            id: (int) $fila['id'],
            titulo: $fila['titulo'],
            autorId: (int) $fila['autor_id'],
            generoId: (int) $fila['genero_id'],
            paginas: (int) $fila['paginas'],
            disponible: (bool) $fila['disponible'],
        );
    }
}
