<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\PlanetaRepository;
use Archivo\Seguridad\Acceso;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Peticion;
use Archivo\Soporte\Vista;

final class PlanetasControlador
{
    public function __construct(private readonly PlanetaRepository $planetas)
    {
    }

    public function listar(string $metodo): void
    {
        if (!Acceso::exigirSesion() || !Peticion::permitir($metodo, 'GET')) {
            return;
        }

        Vista::mostrar('planetas', [
            'titulo' => 'Planetas',
            'planetas' => $this->planetas->listar(),
        ]);
    }

    public function mostrar(string $metodo, array $consulta): void
    {
        if (!Acceso::exigirSesion() || !Peticion::permitir($metodo, 'GET')) {
            return;
        }

        $id = Entrada::id($consulta['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador del planeta no es válido.');
            return;
        }

        $planeta = $this->planetas->buscarPorId($id);
        if ($planeta === null) {
            Vista::error(404, 'No hay ningún planeta con ese identificador.');
            return;
        }

        Vista::mostrar('planeta', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta,
            'bases' => $this->planetas->listarBases($id),
        ]);
    }
}
