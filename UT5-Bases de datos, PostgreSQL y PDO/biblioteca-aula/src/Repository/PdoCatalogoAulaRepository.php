<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\FichaLibro;
use PDO;

final class PdoCatalogoAulaRepository
{
    public function __construct(private PDO $pdo) {}

    public function buscarPorId(int $id): ?FichaLibro
    {
        $stmt = $this->pdo->prepare('SELECT id, titulo FROM catalogo_aula WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        if ($fila === false) {
            return null;
        }

        return new FichaLibro((int) $fila['id'], $fila['titulo']);
    }
}
