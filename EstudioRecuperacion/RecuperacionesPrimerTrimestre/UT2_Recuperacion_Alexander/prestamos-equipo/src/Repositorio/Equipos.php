<?php
declare(strict_types=1);

namespace Prestamos\Repositorio;

use Prestamos\Modelo\Equipo;

interface Equipos
{
    /** @return list<Equipo> */
    public function todos(): array;

    // C1. Declara el contrato de búsqueda.
    public function buscar(int $id): ?Equipo;
}
