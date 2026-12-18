<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class ExpedicionRepositorio implements Repositorio
{
    private const CONSULTA = "SELECT e.id, e.nombre, e.fecha_salida,
                                     to_char(e.fecha_salida, 'DD/MM/YYYY') AS fecha,
                                     e.base_id, e.faccion_id, e.nave_id,
                                     b.nombre AS base, b.planeta_id, p.nombre AS planeta,
                                     f.nombre AS faccion, n.nombre AS nave
                                FROM expediciones e
                                JOIN bases b     ON b.id = e.base_id
                                JOIN planetas p  ON p.id = b.planeta_id
                                JOIN facciones f ON f.id = e.faccion_id
                                JOIN naves n     ON n.id = e.nave_id";

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->filtrar(null, null);
    }

    public function filtrar(?int $planetaId, ?int $faccionId): array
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

    public function buscar(int $id): ?array
    {
        $stmt = $this->pdo->prepare(self::CONSULTA . ' WHERE e.id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : $fila;
    }

    public function listarTripulacion(int $expedicionId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT pa.personaje_id, pe.nombre AS personaje, pa.cometido
               FROM participaciones pa
               JOIN personajes pe ON pe.id = pa.personaje_id
              WHERE pa.expedicion_id = :expedicion
              ORDER BY pe.id'
        );
        $stmt->execute(['expedicion' => $expedicionId]);

        return $stmt->fetchAll();
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO expediciones (nombre, fecha_salida, base_id, faccion_id, nave_id)
             VALUES (:nombre, :fecha, :base, :faccion, :nave)
             RETURNING id'
        );
        $stmt->execute($this->parametros($datos));

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE expediciones
                SET nombre = :nombre, fecha_salida = :fecha, base_id = :base, faccion_id = :faccion, nave_id = :nave
              WHERE id = :id'
        );
        $stmt->execute([...$this->parametros($datos), 'id' => $id]);

        return $stmt->rowCount() === 1;
    }

    public function borrar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM expediciones WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() === 1;
    }

    public function insertarParticipaciones(int $expedicionId, array $participaciones): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO participaciones (expedicion_id, personaje_id, cometido)
             VALUES (:expedicion, :personaje, :cometido)'
        );

        foreach ($participaciones as $participacion) {
            $stmt->execute([
                'expedicion' => $expedicionId,
                'personaje' => $participacion['personaje_id'],
                'cometido' => $participacion['cometido'],
            ]);
        }
    }

    public function borrarParticipaciones(int $expedicionId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM participaciones WHERE expedicion_id = :expedicion');
        $stmt->execute(['expedicion' => $expedicionId]);
    }

    private function parametros(array $datos): array
    {
        return [
            'nombre' => $datos['nombre'],
            'fecha' => $datos['fecha_salida'],
            'base' => $datos['base_id'],
            'faccion' => $datos['faccion_id'],
            'nave' => $datos['nave_id'],
        ];
    }
}
