<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Repositorio\Repositorio;
use PDO;

final class PersonajesControlador extends CatalogoControlador
{
    protected function seccion(): string
    {
        return 'personajes';
    }

    protected function clave(): string
    {
        return 'personaje';
    }

    protected function textos(): array
    {
        return [
            'titulo' => 'Personajes',
            'alta' => 'Alta de personaje',
            'editar' => 'Editar personaje',
            'id_invalido' => 'El identificador del personaje no es válido.',
            'no_existe' => 'No hay ningún personaje con ese identificador.',
            'nombre_invalido' => 'El nombre del personaje debe tener entre 1 y 80 caracteres.',
            'creado' => 'Personaje «%s» creado.',
            'actualizado' => 'Personaje «%s» actualizado.',
            'borrado' => 'Personaje borrado.',
            'conflicto' => 'No se puede borrar el personaje porque participa en al menos una expedición.',
        ];
    }

    protected function repositorio(PDO $pdo): Repositorio
    {
        return new PersonajeRepositorio($pdo);
    }

    /** Búsqueda por nombre (apartado 9): sin texto se muestra el listado completo. */
    protected function datosListado(PDO $pdo, array $consulta): array
    {
        $nombre = is_string($consulta['nombre'] ?? null) ? trim($consulta['nombre']) : '';
        $repositorio = new PersonajeRepositorio($pdo);

        return [
            'nombre' => $nombre,
            'personajes' => $nombre === '' ? $repositorio->listar() : $repositorio->buscarPorNombre($nombre),
        ];
    }
}
