<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Repositorio\Repositorio;
use PDO;

final class PlanetasControlador extends CatalogoControlador
{
    protected function seccion(): string
    {
        return 'planetas';
    }

    protected function clave(): string
    {
        return 'planeta';
    }

    protected function textos(): array
    {
        return [
            'titulo' => 'Planetas',
            'alta' => 'Alta de planeta',
            'editar' => 'Editar planeta',
            'id_invalido' => 'El identificador del planeta no es válido.',
            'no_existe' => 'No hay ningún planeta con ese identificador.',
            'nombre_invalido' => 'El nombre del planeta debe tener entre 1 y 80 caracteres.',
            'creado' => 'Planeta «%s» creado.',
            'actualizado' => 'Planeta «%s» actualizado.',
            'borrado' => 'Planeta borrado.',
            'conflicto' => 'No se puede borrar el planeta porque tiene bases asociadas.',
        ];
    }

    protected function repositorio(PDO $pdo): Repositorio
    {
        return new PlanetaRepositorio($pdo);
    }

    protected function datosFicha(PDO $pdo, array $fila): array
    {
        return ['bases' => (new BaseRepositorio($pdo))->listarPorPlaneta((int) $fila['id'])];
    }
}
