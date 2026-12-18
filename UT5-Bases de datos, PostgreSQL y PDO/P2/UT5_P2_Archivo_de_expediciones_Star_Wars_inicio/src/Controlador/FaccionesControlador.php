<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\Repositorio;
use PDO;

final class FaccionesControlador extends CatalogoControlador
{
    protected function seccion(): string
    {
        return 'facciones';
    }

    protected function clave(): string
    {
        return 'faccion';
    }

    protected function textos(): array
    {
        return [
            'titulo' => 'Facciones',
            'alta' => 'Alta de facción',
            'editar' => 'Editar facción',
            'id_invalido' => 'El identificador de la facción no es válido.',
            'no_existe' => 'No hay ninguna facción con ese identificador.',
            'nombre_invalido' => 'El nombre de la facción debe tener entre 1 y 80 caracteres.',
            'creado' => 'Facción «%s» creada.',
            'actualizado' => 'Facción «%s» actualizada.',
            'borrado' => 'Facción borrada.',
            'conflicto' => 'No se puede borrar la facción porque organiza al menos una expedición.',
        ];
    }

    protected function repositorio(PDO $pdo): Repositorio
    {
        return new FaccionRepositorio($pdo);
    }
}
