<?php
declare(strict_types=1);

namespace Prestamos\Servicio;

use InvalidArgumentException;
use Prestamos\Modelo\PrestamoException;
use Prestamos\Repositorio\Equipos;

final class Lotes
{
    public function __construct(private Equipos $equipos)
    {
    }

    public function cotizar(array $lineas, int $presupuesto, bool $socio): array
    {
        // S2. Implementa la cotización sin cambiar existencias.
        return ['items' => [], 'total' => 0];
    }

    public function confirmar(array $lineas, int $presupuesto, bool $socio): array
    {
        // S2. Este recorrido modifica existencias antes de validar el lote completo.
        foreach ($lineas as $linea) {
            $equipo = $this->equipos->buscar($linea['id']);
            if ($equipo === null) {
                throw new PrestamoException('Equipo inexistente: ' . $linea['id'] . '.');
            }
            $equipo->reservar($linea['unidades']);
        }
        return $this->cotizar($lineas, $presupuesto, $socio);
    }
}
