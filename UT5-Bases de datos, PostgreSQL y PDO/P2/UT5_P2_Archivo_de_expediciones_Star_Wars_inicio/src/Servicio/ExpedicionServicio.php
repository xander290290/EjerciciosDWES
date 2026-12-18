<?php

declare(strict_types=1);

namespace Archivo\Servicio;

use Archivo\Repositorio\ExpedicionRepositorio;
use PDO;
use Throwable;

/**
 * Coordina en una transacción las escrituras de una expedición y su tripulación.
 */
final class ExpedicionServicio
{
    private readonly ExpedicionRepositorio $expediciones;

    public function __construct(private readonly PDO $pdo)
    {
        $this->expediciones = new ExpedicionRepositorio($pdo);
    }

    /**
     * Da de alta ($id null) o edita una expedición. $datos contiene los campos validados
     * y, en la clave participaciones, filas con personaje_id y cometido.
     * Devuelve el ID guardado, o null si la expedición que se quería editar no existe.
     */
    public function guardar(array $datos, ?int $id): ?int
    {
        return $this->enTransaccion(function () use ($datos, $id): ?int {
            if ($id === null) {
                $id = $this->expediciones->crear($datos);
            } elseif (!$this->expediciones->actualizar($id, $datos)) {
                return null;
            } else {
                $this->expediciones->borrarParticipaciones($id);
            }

            $this->expediciones->insertarParticipaciones($id, $datos['participaciones']);

            return $id;
        });
    }

    /** Borra la tripulación y la expedición. Devuelve false si la expedición no existe. */
    public function borrar(int $id): bool
    {
        return $this->enTransaccion(function () use ($id): bool {
            $this->expediciones->borrarParticipaciones($id);

            return $this->expediciones->borrar($id);
        });
    }

    private function enTransaccion(callable $operacion): mixed
    {
        $this->pdo->beginTransaction();

        try {
            $resultado = $operacion();
            // Si no se ha escrito nada útil (registro inexistente), se revierte igualmente.
            if ($resultado === null || $resultado === false) {
                $this->pdo->rollBack();
            } else {
                $this->pdo->commit();
            }

            return $resultado;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
