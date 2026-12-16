<?php
declare(strict_types=1);

namespace Prestamos\Servicio;

use InvalidArgumentException;
use Prestamos\Modelo\Equipo;
use Prestamos\Modelo\Estado;
use Prestamos\Repositorio\Equipos;

final class Opciones
{
    public function __construct(private Equipos $equipos)
    {
    }

    public function buscar(int $unidades, int $presupuesto, bool $socio): array
    {
        if ($unidades < 1 || $presupuesto < 0) {
            throw new InvalidArgumentException('Cantidad o presupuesto no válidos.');
        }
        // S1. Filtra, transforma y ordena sin cambiar el repositorio.
        $filtrado = array_filter($unidades,
            fn (Equipo $equipo): bool => {
                
            }
        );
        return [];
    }
}
