<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Modelo\NuevaExpedicion;
use PDO;
use Throwable;

final class ExpedicionRepository
{
    private const CONSULTA = "SELECT e.id, e.nombre, e.fecha_salida,
                                     to_char(e.fecha_salida, 'DD/MM/YYYY') AS fecha,
                                     b.nombre AS base, p.nombre AS planeta,
                                     f.nombre AS faccion, n.nombre AS nave
                                FROM expediciones e
                                JOIN bases b     ON b.id = e.base_id
                                JOIN planetas p  ON p.id = b.planeta_id
                                JOIN facciones f ON f.id = e.faccion_id
                                JOIN naves n     ON n.id = e.nave_id";

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listar(?int $planetaId = null, ?int $faccionId = null): array
    {
        $condiciones = [];
        $parametros = [];

        if ($planetaId !== null) {
            $condiciones[] = 'b.planeta_id = :planeta';
            $parametros['planeta'] = $planetaId;
        }

        if ($faccionId !== null) {
            $condiciones[] = 'e.faccion_id = :faccion';
            $parametros['faccion'] = $faccionId;
        }

        $sql = self::CONSULTA;
        if ($condiciones !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
        }
        $sql .= ' ORDER BY e.fecha_salida, e.id';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare(self::CONSULTA . ' WHERE e.id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function listarTripulacion(int $expedicionId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT pe.nombre AS personaje, pa.cometido
               FROM participaciones pa
               JOIN personajes pe ON pe.id = pa.personaje_id
              WHERE pa.expedicion_id = :expedicion
              ORDER BY pe.id'
        );
        $stmt->execute(['expedicion' => $expedicionId]);

        return $stmt->fetchAll();
    }

    public function registrar(NuevaExpedicion $expedicion): int
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO expediciones (nombre, fecha_salida, base_id, faccion_id, nave_id)
                 VALUES (:nombre, :fecha, :base, :faccion, :nave)
                 RETURNING id'
            );
            $stmt->execute([
                'nombre' => $expedicion->nombre,
                'fecha' => $expedicion->fechaSalida,
                'base' => $expedicion->baseId,
                'faccion' => $expedicion->faccionId,
                'nave' => $expedicion->naveId,
            ]);
            $id = (int) $stmt->fetchColumn();

            $participacion = $this->pdo->prepare(
                'INSERT INTO participaciones (expedicion_id, personaje_id, cometido)
                 VALUES (:expedicion, :personaje, :cometido)'
            );
            foreach ($expedicion->tripulacion as $tripulante) {
                $participacion->execute([
                    'expedicion' => $id,
                    'personaje' => $tripulante['personaje_id'],
                    'cometido' => $tripulante['cometido'],
                ]);
            }

            $this->pdo->commit();

            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
