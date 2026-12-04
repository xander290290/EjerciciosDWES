<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\NaveEnUsoException;
use Archivo\Repositorio\NaveRepository;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Peticion;
use Archivo\Soporte\Vista;

final class NavesControlador
{
    public function __construct(private readonly NaveRepository $naves)
    {
    }

    public function listar(string $metodo): void
    {
        if (!Acceso::exigirSesion() || !Peticion::permitir($metodo, 'GET')) {
            return;
        }

        Vista::mostrar('naves', [
            'titulo' => 'Naves',
            'naves' => $this->naves->listar(),
            'gestor' => Acceso::esGestor(),
        ]);
    }

    public function formulario(string $metodo, array $consulta, array $formulario): void
    {
        if (!Acceso::exigirGestor() || !Peticion::permitir($metodo, 'GET', 'POST')) {
            return;
        }

        $nave = null;
        if (array_key_exists('id', $consulta)) {
            $id = Entrada::id($consulta['id']);
            if ($id === null) {
                Vista::error(400, 'El identificador de la nave no es válido.');
                return;
            }

            $nave = $this->naves->buscarPorId($id);
            if ($nave === null) {
                Vista::error(404, 'No hay ninguna nave con ese identificador.');
                return;
            }
        }

        if ($metodo === 'GET') {
            $this->mostrarFormulario($nave, $nave['nombre'] ?? '');
            return;
        }

        $nombre = Entrada::texto($formulario['nombre'] ?? null);
        if ($nombre === null) {
            $recibido = $formulario['nombre'] ?? '';
            $this->mostrarFormulario(
                $nave,
                is_string($recibido) ? $recibido : '',
                'El nombre de la nave debe tener entre 1 y 80 caracteres.'
            );
            return;
        }

        if ($nave === null) {
            $this->naves->crear($nombre);
            Sesion::avisar('Nave «' . $nombre . '» creada.');
        } else {
            if (!$this->naves->actualizar((int) $nave['id'], $nombre)) {
                Vista::error(404, 'No hay ninguna nave con ese identificador.');
                return;
            }
            Sesion::avisar('Nave «' . $nombre . '» actualizada.');
        }

        Vista::redirigir('/naves.php');
    }

    public function borrar(string $metodo, array $formulario): void
    {
        if (!Acceso::exigirGestor() || !Peticion::permitir($metodo, 'POST')) {
            return;
        }

        $id = Entrada::id($formulario['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la nave no es válido.');
            return;
        }

        $nave = $this->naves->buscarPorId($id);
        if ($nave === null) {
            Vista::error(404, 'No hay ninguna nave con ese identificador.');
            return;
        }

        try {
            $borrada = $this->naves->eliminar($id);
        } catch (NaveEnUsoException) {
            Vista::error(
                409,
                'No se puede borrar «' . $nave['nombre'] . '» porque figura en al menos una expedición. '
                . 'La nave se conserva en el catálogo.'
            );
            return;
        }

        if (!$borrada) {
            Vista::error(404, 'No hay ninguna nave con ese identificador.');
            return;
        }

        Sesion::avisar('Nave «' . $nave['nombre'] . '» borrada.');
        Vista::redirigir('/naves.php');
    }

    private function mostrarFormulario(?array $nave, string $nombre, ?string $error = null): void
    {
        Vista::mostrar('nave-formulario', [
            'titulo' => $nave === null ? 'Nueva nave' : 'Editar nave',
            'nave' => $nave,
            'nombre' => $nombre,
            'error' => $error,
        ], $error === null ? 200 : 422);
    }
}
