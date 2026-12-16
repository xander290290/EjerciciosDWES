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
        $disponibles = array_filter(
            $this->equipos->todos(),
            fn (Equipo $equipo): bool => $equipo->estado === Estado::Disponible
                && $equipo->libres() >= $unidades
        );

        $filas = array_map(
            fn (Equipo $equipo): array => [
                'id' => $equipo->id,
                'importe' => $equipo->importe($unidades, $socio),
                'libresDespues' => $equipo->libres() - $unidades,
            ],
            $disponibles
        );

        $opciones = array_filter($filas, fn (array $fila): bool => $fila['importe'] <= $presupuesto);

        // usort ordena y, además, deja claves consecutivas desde 0.
        usort(
            $opciones,
            fn (array $a, array $b): int => [$a['importe'], $a['id']] <=> [$b['importe'], $b['id']]
        );

        return $opciones;
    }
}
