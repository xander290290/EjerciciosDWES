<?php
declare(strict_types=1);

namespace Parque\Modelo;

final class Catalogo
{
    public const RUTAS = [
        12 => ['nombre' => 'Senda del Mirador', 'distancia' => '3 km'],
        21 => ['nombre' => 'Vuelta al Embalse', 'distancia' => '5 km'],
        34 => ['nombre' => 'Camino de los Pinos', 'distancia' => '7 km'],
    ];

    public static function idValido(mixed $id): ?int
    {
        foreach (array_keys(self::RUTAS) as $idRuta) {
            if ($id === (string) $idRuta) {
                return $idRuta;
            }
        }

        return null;
    }
}
