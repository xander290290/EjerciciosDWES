<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\NaveRepositorio;
use Archivo\Repositorio\Repositorio;
use PDO;

final class NavesControlador extends CatalogoControlador
{
    protected function seccion(): string
    {
        return 'naves';
    }

    protected function clave(): string
    {
        return 'nave';
    }

    protected function textos(): array
    {
        return [
            'titulo' => 'Naves',
            'alta' => 'Alta de nave',
            'editar' => 'Editar nave',
            'id_invalido' => 'El identificador de la nave no es válido.',
            'no_existe' => 'No hay ninguna nave con ese identificador.',
            'nombre_invalido' => 'El nombre de la nave debe tener entre 1 y 80 caracteres.',
            'creado' => 'Nave «%s» creada.',
            'actualizado' => 'Nave «%s» actualizada.',
            'borrado' => 'Nave borrada.',
            'conflicto' => 'No se puede borrar la nave porque figura en al menos una expedición.',
        ];
    }

    protected function repositorio(PDO $pdo): Repositorio
    {
        return new NaveRepositorio($pdo);
    }
}
