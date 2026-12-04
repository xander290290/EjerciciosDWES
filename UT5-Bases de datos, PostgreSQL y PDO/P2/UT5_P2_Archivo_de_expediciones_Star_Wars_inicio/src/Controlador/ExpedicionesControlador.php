<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Modelo\NuevaExpedicion;
use Archivo\Repositorio\CatalogoRepository;
use Archivo\Repositorio\ExpedicionRepository;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Peticion;
use Archivo\Soporte\Vista;

final class ExpedicionesControlador
{
    public function __construct(
        private readonly ExpedicionRepository $expediciones,
        private readonly CatalogoRepository $catalogo,
    ) {
    }

    public function listar(string $metodo, array $consulta): void
    {
        if (!Acceso::exigirSesion() || !Peticion::permitir($metodo, 'GET')) {
            return;
        }

        $planetas = $this->catalogo->planetas();
        $facciones = $this->catalogo->facciones();

        $planeta = $this->leerFiltro($consulta, 'planeta', $planetas);
        $faccion = $this->leerFiltro($consulta, 'faccion', $facciones);
        if ($planeta === false || $faccion === false) {
            Vista::error(400, 'El filtro elegido no es válido.');
            return;
        }

        Vista::mostrar('expediciones', [
            'titulo' => 'Expediciones',
            'planetas' => $planetas,
            'facciones' => $facciones,
            'planeta' => $planeta,
            'faccion' => $faccion,
            'expediciones' => $this->expediciones->listar($planeta, $faccion),
            'gestor' => Acceso::esGestor(),
        ]);
    }

    public function mostrar(string $metodo, array $consulta): void
    {
        if (!Acceso::exigirSesion() || !Peticion::permitir($metodo, 'GET')) {
            return;
        }

        $id = Entrada::id($consulta['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la expedición no es válido.');
            return;
        }

        $expedicion = $this->expediciones->buscarPorId($id);
        if ($expedicion === null) {
            Vista::error(404, 'No hay ninguna expedición con ese identificador.');
            return;
        }

        Vista::mostrar('expedicion', [
            'titulo' => $expedicion['nombre'],
            'expedicion' => $expedicion,
            'tripulacion' => $this->expediciones->listarTripulacion($id),
        ]);
    }

    public function registrar(string $metodo, array $formulario): void
    {
        if (!Acceso::exigirGestor() || !Peticion::permitir($metodo, 'GET', 'POST')) {
            return;
        }

        $opciones = [
            'bases' => $this->catalogo->basesConPlaneta(),
            'facciones' => $this->catalogo->facciones(),
            'naves' => $this->catalogo->naves(),
            'personajes' => $this->catalogo->personajes(),
        ];

        if ($metodo === 'GET') {
            $this->mostrarFormulario($opciones, []);
            return;
        }

        [$expedicion, $errores] = $this->validar($formulario, $opciones);
        if ($expedicion === null) {
            $this->mostrarFormulario($opciones, $formulario, $errores);
            return;
        }

        $id = $this->expediciones->registrar($expedicion);
        Sesion::avisar('Expedición registrada');
        Vista::redirigir('/expedicion.php?id=' . $id);
    }

    private function validar(array $f, array $opciones): array
    {
        $errores = [];

        $nombre = Entrada::texto($f['nombre'] ?? null);
        if ($nombre === null) {
            $errores[] = 'El nombre debe tener entre 1 y 80 caracteres.';
        }

        $fecha = Entrada::fecha($f['fecha_salida'] ?? null);
        if ($fecha === null) {
            $errores[] = 'La fecha de salida no es válida.';
        }

        $baseId = $this->elegido($f['base_id'] ?? null, $opciones['bases']);
        if ($baseId === null) {
            $errores[] = 'Elige una base del archivo.';
        }

        $faccionId = $this->elegido($f['faccion_id'] ?? null, $opciones['facciones']);
        if ($faccionId === null) {
            $errores[] = 'Elige una facción del archivo.';
        }

        $naveId = $this->elegido($f['nave_id'] ?? null, $opciones['naves']);
        if ($naveId === null) {
            $errores[] = 'Elige una nave del archivo.';
        }

        [$tripulacion, $erroresTripulacion] = $this->validarTripulacion(
            $f['tripulacion'] ?? null,
            array_column($opciones['personajes'], 'nombre', 'id')
        );
        $errores = [...$errores, ...$erroresTripulacion];

        if ($errores !== []) {
            return [null, $errores];
        }

        return [new NuevaExpedicion($nombre, $fecha, $baseId, $faccionId, $naveId, $tripulacion), []];
    }

    private function validarTripulacion(mixed $filas, array $personajes): array
    {
        if (!is_array($filas) || $filas === []) {
            return [[], ['Añade al menos un tripulante con su cometido.']];
        }

        $tripulacion = [];
        $errores = [];

        foreach ($filas as $fila) {
            if (!is_array($fila)) {
                $errores['fila'] = 'Cada tripulante debe tener personaje y cometido.';
                continue;
            }

            $personajeId = $this->elegido($fila['personaje_id'] ?? null, $personajes);
            if ($personajeId === null) {
                $errores['personaje'] = 'Cada tripulante debe ser un personaje del archivo.';
            }

            $cometido = Entrada::texto($fila['cometido'] ?? null);
            if ($cometido === null) {
                $errores['cometido'] = 'El cometido de cada tripulante debe tener entre 1 y 80 caracteres.';
            }

            if ($personajeId === null || $cometido === null) {
                continue;
            }

            if (isset($tripulacion[$personajeId])) {
                $errores['repetido' . $personajeId] = $personajes[$personajeId]
                    . ' aparece más de una vez en la tripulación.';
                continue;
            }

            $tripulacion[$personajeId] = ['personaje_id' => $personajeId, 'cometido' => $cometido];
        }

        return [array_values($tripulacion), array_values($errores)];
    }

    private function elegido(mixed $valor, array $opciones): ?int
    {
        $id = Entrada::id($valor);

        return $id !== null && array_key_exists($id, $opciones) ? $id : null;
    }

    private function leerFiltro(array $consulta, string $clave, array $opciones): int|false|null
    {
        $valor = $consulta[$clave] ?? '';
        if ($valor === '') {
            return null;
        }

        return $this->elegido($valor, $opciones) ?? false;
    }

    private function mostrarFormulario(array $opciones, array $valores, array $errores = []): void
    {
        $texto = static fn (string $clave): string => is_string($valores[$clave] ?? null) ? $valores[$clave] : '';

        Vista::mostrar('expedicion-formulario', [
            'titulo' => 'Registrar expedición',
            ...$opciones,
            'valores' => [
                'nombre' => $texto('nombre'),
                'fecha_salida' => $texto('fecha_salida'),
                'base_id' => $texto('base_id'),
                'faccion_id' => $texto('faccion_id'),
                'nave_id' => $texto('nave_id'),
            ],
            'errores' => $errores,
        ], $errores === [] ? 200 : 422);
    }
}
