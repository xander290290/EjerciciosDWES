<?php
declare(strict_types=1);

namespace Prestamos\Modelo;

use InvalidArgumentException;

abstract class Equipo
{
    public readonly string $nombre;

    public function __construct(
        public readonly int $id,
        string $nombre,
        public readonly Estado $estado,
        public readonly int $total,
        private int $prestadas
    ) {
        $this->nombre = trim($nombre);
        if ($id < 1 || $this->nombre === '' || $total < 1 || $prestadas < 0 || $prestadas > $total) {
            throw new InvalidArgumentException('Datos del equipo no válidos.');
        }
    }

    public function libres(): int
    {
        return $this->total - $this->prestadas;
    }

    abstract public function importe(int $unidades, bool $socio): int;

    public function comprobarReserva(int $unidades): void
    {
        if ($unidades < 1) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        // M2. Comprueba estado y unidades disponibles.
        if ($this->estado === Estado::Retirado) {
            throw new PrestamoException('El equipo ' . $this->id . ' está retirado.');
        }
        if ($unidades > $this->libres()) {
            throw new PrestamoException('No quedan unidades suficientes del equipo ' . $this->id . '.');
        }
    }

    public function reservar(int $unidades): void
    {
        // M2. Comprueba la reserva y actualiza las unidades prestadas.
        $this->comprobarReserva($unidades);
        $this->prestadas += $unidades;
    }

    public function devolver(int $unidades): void
    {
        if ($unidades < 1) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        // M2. Comprueba el máximo y aplica la devolución.
        if ($unidades > $this->prestadas) {
            throw new PrestamoException('Se devuelven más unidades de las prestadas.');
        }
        $this->prestadas -= $unidades;
    }
}
