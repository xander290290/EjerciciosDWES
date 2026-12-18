<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Repositorio\Repositorio;
use Archivo\Servicio\ExpedicionServicio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDO;

final class ExpedicionesControlador extends CatalogoControlador
{
    protected function seccion(): string
    {
        return 'expediciones';
    }

    protected function clave(): string
    {
        return 'expedicion';
    }

    protected function textos(): array
    {
        return [
            'titulo' => 'Expediciones',
            'alta' => 'Alta de expedición',
            'editar' => 'Editar expedición',
            'id_invalido' => 'El identificador de la expedición no es válido.',
            'no_existe' => 'No hay ninguna expedición con ese identificador.',
            'nombre_invalido' => 'El nombre de la expedición debe tener entre 1 y 80 caracteres.',
            'creado' => 'Expedición «%s» registrada.',
            'actualizado' => 'Expedición «%s» actualizada.',
            'borrado' => 'Expedición borrada.',
            'conflicto' => 'No se puede borrar la expedición porque otros registros dependen de ella.',
        ];
    }

    protected function repositorio(PDO $pdo): Repositorio
    {
        return new ExpedicionRepositorio($pdo);
    }

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        // Un filtro mal formado en el listado se rechaza con 400 antes del recorrido común.
        if ($metodo === 'GET' && !isset($consulta['id']) && !isset($consulta['accion'])) {
            foreach (['planeta', 'faccion'] as $filtro) {
                if ($this->leerFiltro($consulta, $filtro) === false) {
                    Vista::error(400, 'El filtro elegido no es válido.');
                    return;
                }
            }
        }

        parent::mostrar($metodo, $consulta, $post);
    }

    protected function datosListado(PDO $pdo, array $consulta): array
    {
        $planeta = $this->leerFiltro($consulta, 'planeta') ?: null;
        $faccion = $this->leerFiltro($consulta, 'faccion') ?: null;

        return [
            'planetas' => (new PlanetaRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'planeta' => $planeta,
            'faccion' => $faccion,
            'expediciones' => (new ExpedicionRepositorio($pdo))->filtrar($planeta, $faccion),
        ];
    }

    protected function datosFicha(PDO $pdo, array $fila): array
    {
        return ['tripulacion' => (new ExpedicionRepositorio($pdo))->listarTripulacion((int) $fila['id'])];
    }

    protected function datosFormulario(PDO $pdo, ?array $fila, array $post): array
    {
        if ($post !== []) {
            // El formulario vuelve con errores: se conserva lo que se había escrito.
            $valores = [];
            foreach (['nombre', 'fecha_salida', 'base_id', 'faccion_id', 'nave_id'] as $campo) {
                $valores[$campo] = is_string($post[$campo] ?? null) ? $post[$campo] : '';
            }
            $participaciones = $this->participacionesEnviadas($post['tripulacion'] ?? null);
        } elseif ($fila !== null) {
            $valores = $fila;
            $participaciones = (new ExpedicionRepositorio($pdo))->listarTripulacion((int) $fila['id']);
        } else {
            $valores = ['nombre' => '', 'fecha_salida' => '', 'base_id' => '', 'faccion_id' => '', 'nave_id' => ''];
            $participaciones = [];
        }

        return [
            'valores' => $valores,
            'bases' => (new BaseRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'naves' => (new NaveRepositorio($pdo))->listar(),
            'personajes' => (new PersonajeRepositorio($pdo))->listar(),
            'participaciones' => $participaciones,
        ];
    }

    /** Validación del apartado 8.3. Devuelve [datos, null] o [null, lista de errores]. */
    protected function validar(PDO $pdo, array $post): array
    {
        $errores = [];

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            $errores[] = $this->textos()['nombre_invalido'];
        }

        $fecha = Entrada::fecha($post['fecha_salida'] ?? null);
        if ($fecha === null) {
            $errores[] = 'La fecha de salida no es válida.';
        }

        $baseId = $this->referencia($post['base_id'] ?? null, new BaseRepositorio($pdo));
        if ($baseId === null) {
            $errores[] = 'Elige una base del archivo.';
        }

        $faccionId = $this->referencia($post['faccion_id'] ?? null, new FaccionRepositorio($pdo));
        if ($faccionId === null) {
            $errores[] = 'Elige una facción del archivo.';
        }

        $naveId = $this->referencia($post['nave_id'] ?? null, new NaveRepositorio($pdo));
        if ($naveId === null) {
            $errores[] = 'Elige una nave del archivo.';
        }

        [$participaciones, $erroresTripulacion] = $this->validarTripulacion($pdo, $post['tripulacion'] ?? null);
        $errores = [...$errores, ...$erroresTripulacion];

        if ($errores !== []) {
            return [null, $errores];
        }

        return [[
            'nombre' => $nombre,
            'fecha_salida' => $fecha,
            'base_id' => $baseId,
            'faccion_id' => $faccionId,
            'nave_id' => $naveId,
            'participaciones' => $participaciones,
        ], null];
    }

    protected function insertar(PDO $pdo, array $datos): int
    {
        return (int) (new ExpedicionServicio($pdo))->guardar($datos, null);
    }

    protected function modificar(PDO $pdo, int $id, array $datos): bool
    {
        return (new ExpedicionServicio($pdo))->guardar($datos, $id) !== null;
    }

    protected function eliminar(PDO $pdo, int $id): bool
    {
        return (new ExpedicionServicio($pdo))->borrar($id);
    }

    private function validarTripulacion(PDO $pdo, mixed $filas): array
    {
        if (!is_array($filas) || $filas === []) {
            return [[], ['Añade al menos un tripulante con su cometido.']];
        }

        $personajes = array_column((new PersonajeRepositorio($pdo))->listar(), 'nombre', 'id');
        $participaciones = [];
        $errores = [];

        foreach ($filas as $fila) {
            if (!is_array($fila)) {
                $errores['fila'] = 'Cada tripulante debe tener personaje y cometido.';
                continue;
            }

            $personajeId = Entrada::id($fila['personaje_id'] ?? null);
            if ($personajeId === null || !isset($personajes[$personajeId])) {
                $errores['personaje'] = 'Cada tripulante debe ser un personaje del archivo.';
                $personajeId = null;
            }

            $cometido = Entrada::texto($fila['cometido'] ?? null);
            if ($cometido === null) {
                $errores['cometido'] = 'El cometido de cada tripulante debe tener entre 1 y 80 caracteres.';
            }

            if ($personajeId === null || $cometido === null) {
                continue;
            }

            if (isset($participaciones[$personajeId])) {
                $errores['repetido' . $personajeId] = $personajes[$personajeId]
                    . ' aparece más de una vez en la tripulación.';
                continue;
            }

            $participaciones[$personajeId] = ['personaje_id' => $personajeId, 'cometido' => $cometido];
        }

        return [array_values($participaciones), array_values($errores)];
    }

    /** Devuelve el ID si es válido y el registro existe en el repositorio indicado. */
    private function referencia(mixed $valor, Repositorio $repositorio): ?int
    {
        $id = Entrada::id($valor);

        return $id !== null && $repositorio->buscar($id) !== null ? $id : null;
    }

    /** null si no se filtra, el ID si es válido, false si está mal formado. */
    private function leerFiltro(array $consulta, string $clave): int|false|null
    {
        $valor = $consulta[$clave] ?? '';
        if ($valor === '') {
            return null;
        }

        return Entrada::id($valor) ?? false;
    }

    /** Filas enviadas en tripulacion, reducidas a cadenas para volver a pintarlas. */
    private function participacionesEnviadas(mixed $filas): array
    {
        if (!is_array($filas)) {
            return [];
        }

        $resultado = [];
        foreach ($filas as $fila) {
            if (is_array($fila)) {
                $resultado[] = [
                    'personaje_id' => is_string($fila['personaje_id'] ?? null) ? $fila['personaje_id'] : '',
                    'cometido' => is_string($fila['cometido'] ?? null) ? $fila['cometido'] : '',
                ];
            }
        }

        return $resultado;
    }
}
