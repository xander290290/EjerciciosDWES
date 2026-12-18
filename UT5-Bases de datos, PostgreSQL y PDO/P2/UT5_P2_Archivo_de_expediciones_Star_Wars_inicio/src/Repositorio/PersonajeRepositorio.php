<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

final class PersonajeRepositorio extends CatalogoRepositorio
{
    protected const TABLA = 'personajes';

    public function buscarPorNombre(string $texto): array
    {
        // Se escapan los comodines de LIKE para buscar el texto tal como lo escribe el usuario.
        $patron = '%' . addcslashes($texto, '\\%_') . '%';

        $stmt = $this->pdo->prepare('SELECT id, nombre FROM personajes WHERE nombre ILIKE :patron ORDER BY id');
        $stmt->execute(['patron' => $patron]);

        return $stmt->fetchAll();
    }
}
