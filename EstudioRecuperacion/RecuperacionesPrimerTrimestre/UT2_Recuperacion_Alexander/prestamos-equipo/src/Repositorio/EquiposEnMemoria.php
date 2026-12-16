<?php
declare(strict_types=1);

namespace Prestamos\Repositorio;

use Prestamos\Modelo\Equipo;
use Prestamos\Modelo\EquipoFragil;
use Prestamos\Modelo\EquipoNormal;
use Prestamos\Modelo\Estado;

final class EquiposEnMemoria implements Equipos
{
    private array $equipos;

    public function __construct()
    {
        $this->equipos = [
            24 => new EquipoNormal(24, 'Panel LED', Estado::Disponible, 2, 1, 1000, 200),
            22 => new EquipoFragil(22, 'Grabadora', Estado::Disponible, 4, 1, 1200, 700),
            23 => new EquipoNormal(23, 'Micrófono', Estado::Retirado, 5, 2, 400, 0),
            21 => new EquipoNormal(21, 'Trípode', Estado::Disponible, 7, 1, 1000, 200),
        ];
    }

    public function todos(): array
    {
        return array_values($this->equipos);
    }

    public function buscar(int $id): ?Equipo
    {
        return $this->equipos[$id] ?? null;
    }
}
