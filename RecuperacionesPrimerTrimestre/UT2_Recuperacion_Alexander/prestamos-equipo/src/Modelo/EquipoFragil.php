<?php
declare(strict_types=1);

namespace Prestamos\Modelo;

use InvalidArgumentException;

final class EquipoFragil extends Equipo
{
    public function __construct(
        int $id, string $nombre, Estado $estado, int $total, int $prestadas,
        private readonly int $precio, private readonly int $suplemento
    ) {
        // M1. Llama al constructor base y comprueba la tarifa.
        if ($precio < 0 || $suplemento < 0){
            throw new InvalidArgumentException('No se admiten precio a suplemento negativos');
        }
        parent::__construct($id, $nombre, $estado, $total, $prestadas);
    }

    public function importe(int $unidades, bool $socio): int
    {
        if ($unidades < 1) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        // M1. Calcula la tarifa de equipo frágil.
        if ($socio){
            return $this->precio * $unidades + $this->suplemento;
        }
        return $this->precio * $unidades;
    }
}
