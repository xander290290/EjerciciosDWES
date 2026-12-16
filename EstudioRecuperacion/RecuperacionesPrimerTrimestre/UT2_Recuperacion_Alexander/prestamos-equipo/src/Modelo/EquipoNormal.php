<?php
declare(strict_types=1);

namespace Prestamos\Modelo;

use InvalidArgumentException;

final class EquipoNormal extends Equipo
{
    public function __construct(
        int $id, string $nombre, Estado $estado, int $total, int $prestadas,
        private readonly int $precio, private readonly int $descuento
    ) {
        parent::__construct($id, $nombre, $estado, $total, $prestadas);
        if ($precio < 0 || $descuento < 0 || $descuento > $precio) {
            throw new InvalidArgumentException('Tarifa normal no válida.');
        }
    }

    public function importe(int $unidades, bool $socio): int
    {
        if ($unidades < 1) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        // M1. Calcula la tarifa normal.
        if ($socio){
            return ($this->precio - $this->descuento) * $unidades;
        }
        return $this->precio * $unidades;
    }
}
