<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\Repositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDO;
use PDOException;

/**
 * Recorrido común de peticiones de una sección (apartado 4.6):
 * listado, ficha, formularios de alta y edición, y escrituras por POST.
 * Cada sección indica su repositorio, sus textos y, si lo necesita,
 * datos extra para las vistas o una validación propia.
 */
abstract class CatalogoControlador
{
    private const CLAVE_FORANEA = '23503';

    public function __construct(protected readonly FactoriaPDO $factoria)
    {
    }

    /** Nombre de la entrada en public y de la carpeta de vistas (planetas, bases...). */
    abstract protected function seccion(): string;

    /** Clave con la que la ficha y el formulario reciben la fila (planeta, base...). */
    abstract protected function clave(): string;

    /**
     * Textos de la sección: titulo, alta, editar, id_invalido, no_existe, nombre_invalido,
     * creado, actualizado, borrado y conflicto.
     */
    abstract protected function textos(): array;

    abstract protected function repositorio(PDO $pdo): Repositorio;

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
            if (!Acceso::gestionar()) {
                return;
            }

            match ($post['accion'] ?? null) {
                'crear' => $this->crear($post),
                'editar' => $this->actualizar($post),
                'borrar' => $this->borrar($post['id'] ?? null),
                default => Vista::error(400, 'La acción solicitada no es válida.'),
            };
            return;
        }

        if ($metodo !== 'GET') {
            header('Allow: GET, POST');
            Vista::error(405, 'La petición debe ser GET o POST.');
            return;
        }

        $accion = $consulta['accion'] ?? null;
        if ($accion === 'nueva') {
            if (Acceso::gestionar()) {
                $this->mostrarFormulario($this->factoria->crear(), $this->textos()['alta'], null, null);
            }
            return;
        }

        if ($accion === 'editar') {
            if (Acceso::gestionar()) {
                $this->mostrarEdicion($consulta['id'] ?? null);
            }
            return;
        }

        if ($accion !== null) {
            Vista::error(400, 'La acción solicitada no es válida.');
            return;
        }

        $pdo = $this->factoria->crear();

        if (!array_key_exists('id', $consulta)) {
            Vista::mostrar($this->seccion() . '/listado', [
                'titulo' => $this->textos()['titulo'],
                ...$this->datosListado($pdo, $consulta),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, $this->textos()['id_invalido']);
            return;
        }

        $fila = $this->repositorio($pdo)->buscar($id);
        if ($fila === null) {
            Vista::error(404, $this->textos()['no_existe']);
            return;
        }

        Vista::mostrar($this->seccion() . '/ficha', [
            'titulo' => $fila['nombre'],
            $this->clave() => $fila,
            ...$this->datosFicha($pdo, $fila),
        ]);
    }

    protected function mostrarEdicion(mixed $valorId): void
    {
        $id = Entrada::id($valorId);
        if ($id === null) {
            Vista::error(400, $this->textos()['id_invalido']);
            return;
        }

        $pdo = $this->factoria->crear();
        $fila = $this->repositorio($pdo)->buscar($id);
        if ($fila === null) {
            Vista::error(404, $this->textos()['no_existe']);
            return;
        }

        $this->mostrarFormulario($pdo, $this->textos()['editar'], $fila, null);
    }

    protected function crear(array $post): void
    {
        $pdo = $this->factoria->crear();

        [$datos, $error] = $this->validar($pdo, $post);
        if ($datos === null) {
            $this->mostrarFormulario($pdo, $this->textos()['alta'], null, $error, $post);
            return;
        }

        $id = $this->insertar($pdo, $datos);
        Sesion::avisar(sprintf($this->textos()['creado'], $datos['nombre']));
        Vista::redirigir('/' . $this->seccion() . '.php?id=' . $id);
    }

    protected function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, $this->textos()['id_invalido']);
            return;
        }

        $pdo = $this->factoria->crear();
        $fila = $this->repositorio($pdo)->buscar($id);
        if ($fila === null) {
            Vista::error(404, $this->textos()['no_existe']);
            return;
        }

        [$datos, $error] = $this->validar($pdo, $post);
        if ($datos === null) {
            $this->mostrarFormulario($pdo, $this->textos()['editar'], $fila, $error, $post);
            return;
        }

        if (!$this->modificar($pdo, $id, $datos)) {
            Vista::error(404, $this->textos()['no_existe']);
            return;
        }

        Sesion::avisar(sprintf($this->textos()['actualizado'], $datos['nombre']));
        Vista::redirigir('/' . $this->seccion() . '.php?id=' . $id);
    }

    protected function borrar(mixed $valorId): void
    {
        $id = Entrada::id($valorId);
        if ($id === null) {
            Vista::error(400, $this->textos()['id_invalido']);
            return;
        }

        try {
            $borrado = $this->eliminar($this->factoria->crear(), $id);
        } catch (PDOException $e) {
            if ($e->getCode() === self::CLAVE_FORANEA) {
                Vista::error(409, $this->textos()['conflicto']);
                return;
            }
            throw $e;
        }

        if (!$borrado) {
            Vista::error(404, $this->textos()['no_existe']);
            return;
        }

        Sesion::avisar($this->textos()['borrado']);
        Vista::redirigir('/' . $this->seccion() . '.php');
    }

    /**
     * Muestra el formulario de alta ($fila null) o de edición. Con $error responde 422.
     * $post contiene lo enviado cuando el formulario vuelve con errores.
     */
    protected function mostrarFormulario(PDO $pdo, string $titulo, ?array $fila, string|array|null $error, array $post = []): void
    {
        Vista::mostrar($this->seccion() . '/formulario', [
            'titulo' => $titulo,
            $this->clave() => $fila,
            'error' => $error,
            ...$this->datosFormulario($pdo, $fila, $post),
        ], $error === null ? 200 : 422);
    }

    /**
     * Valida lo recibido. Devuelve [datos, null] si es válido o [null, mensaje] si no lo es.
     */
    protected function validar(PDO $pdo, array $post): array
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            return [null, $this->textos()['nombre_invalido']];
        }

        return [['nombre' => $nombre], null];
    }

    protected function datosListado(PDO $pdo, array $consulta): array
    {
        return [$this->seccion() => $this->repositorio($pdo)->listar()];
    }

    protected function datosFicha(PDO $pdo, array $fila): array
    {
        return [];
    }

    protected function datosFormulario(PDO $pdo, ?array $fila, array $post): array
    {
        return [];
    }

    protected function insertar(PDO $pdo, array $datos): int
    {
        return $this->repositorio($pdo)->crear($datos);
    }

    protected function modificar(PDO $pdo, int $id, array $datos): bool
    {
        return $this->repositorio($pdo)->actualizar($id, $datos);
    }

    protected function eliminar(PDO $pdo, int $id): bool
    {
        return $this->repositorio($pdo)->borrar($id);
    }
}
