<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Repositorio\Repositorio;
use Archivo\Soporte\Entrada;
use PDO;

final class BasesControlador extends CatalogoControlador
{
    protected function seccion(): string
    {
        return 'bases';
    }

    protected function clave(): string
    {
        return 'base';
    }

    protected function textos(): array
    {
        return [
            'titulo' => 'Bases',
            'alta' => 'Alta de base',
            'editar' => 'Editar base',
            'id_invalido' => 'El identificador de la base no es válido.',
            'no_existe' => 'No hay ninguna base con ese identificador.',
            'nombre_invalido' => 'El nombre de la base debe tener entre 1 y 80 caracteres.',
            'creado' => 'Base «%s» creada.',
            'actualizado' => 'Base «%s» actualizada.',
            'borrado' => 'Base borrada.',
            'conflicto' => 'No se puede borrar la base porque es el punto de salida de al menos una expedición.',
        ];
    }

    protected function repositorio(PDO $pdo): Repositorio
    {
        return new BaseRepositorio($pdo);
    }

    protected function validar(PDO $pdo, array $post): array
    {
        [$datos, $error] = parent::validar($pdo, $post);
        if ($datos === null) {
            return [null, $error];
        }

        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        if ($planetaId === null || (new PlanetaRepositorio($pdo))->buscar($planetaId) === null) {
            return [null, 'Elige un planeta del archivo.'];
        }

        return [['nombre' => $datos['nombre'], 'planeta_id' => $planetaId], null];
    }

    protected function datosFormulario(PDO $pdo, ?array $fila, array $post): array
    {
        return ['planetas' => (new PlanetaRepositorio($pdo))->listar()];
    }
}
