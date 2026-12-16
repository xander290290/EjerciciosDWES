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
        if ($lineas === [] || $presupuesto < 0) {
            throw new InvalidArgumentException('Lote vacío o presupuesto negativo.');
        }

        // Agrupa por id. El array conserva el orden de la primera aparición.
        $unidadesPorId = [];
        foreach ($lineas as $linea) {
            if ($linea['id'] < 1 || $linea['unidades'] < 1) {
                throw new InvalidArgumentException('El id y las unidades deben ser positivos.');
            }
            $unidadesPorId[$linea['id']] = ($unidadesPorId[$linea['id']] ?? 0) + $linea['unidades'];
        }

        $items = [];
        foreach ($unidadesPorId as $id => $unidades) {
            $equipo = $this->equipos->buscar($id);
            if ($equipo === null) {
                throw new PrestamoException('Equipo inexistente: ' . $id . '.');
            }
            $equipo->comprobarReserva($unidades);
            $items[] = [
                'id' => $id,
                'unidades' => $unidades,
                'importe' => $equipo->importe($unidades, $socio),
            ];
        }

        $total = array_reduce($items, fn (int $suma, array $item): int => $suma + $item['importe'], 0);
        if ($total > $presupuesto) {
            throw new PrestamoException('El lote supera el presupuesto.');
        }

        return ['items' => $items, 'total' => $total];
    }

    public function confirmar(array $lineas, int $presupuesto, bool $socio): array
    {
        // S2. Valida el lote completo antes de modificar ninguna existencia.
        $cotizacion = $this->cotizar($lineas, $presupuesto, $socio);
        foreach ($cotizacion['items'] as $item) {
            $this->equipos->buscar($item['id'])->reservar($item['unidades']);
        }

        return $cotizacion;
    }
}
