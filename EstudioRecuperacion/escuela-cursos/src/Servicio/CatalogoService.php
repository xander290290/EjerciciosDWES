<?php

declare(strict_types=1);

namespace Escuela\Curso\Servicio;

use Escuela\Curso\Contrato\CursoRepository;
use Escuela\Curso\Excepcion\CursoException;
use Escuela\Curso\Modelo\{Curso, EstadoCurso};

final class CatalogoService
{
    public function __construct(private CursoRepository $repository)
    {
    }

    public function filtrar(
        string $texto = '',
        ?EstadoCurso $estado = null,
        bool $soloConPlazas = false
    ): array
    {
        $texto = mb_strtolower(trim($texto), 'UTF-8');

        // TODO F1: filtra los cursos mediante array_filter.
        return array_values(array_filter($this->repository->todos(),
        fn (Curso $curso): bool =>
            str_contains($curso->nombreNormalizado(), $texto) &&
            ($estado === null || $curso->estado() === $estado) &&
            (!$soloConPlazas || ($curso->estado() === EstadoCurso::Abierto && $curso->plazasLibres() > 0))));
    }

    public function ordenar(array $cursos): array
    {
        // TODO F2: ordena una copia mediante usort y un callback.
        usort($cursos, fn (Curso $a, Curso $b) => [$a->precioPlaza(), $a->id()] <=> [$b->precioPlaza(), $b->id()]);
        return $cursos;
    }

    public function etiquetas(array $cursos, string $prefijo = 'Curso: '): array
    {
        // TODO F3: array_map y arrow function.
        return array_map(fn (Curso $curso): string => $curso->etiqueta($prefijo), $cursos);
    }

    public function resumen(array $cursos): array
    {
        // TODO F4: calcula las tres cifras mediante array_reduce.
        return array_reduce(
            $cursos,
            function (array $acumulado, Curso $curso): array {
                $acumulado['cantidad']++;
                $acumulado['libres']+=$curso->plazasLibres();
                $acumulado['importeCentimos'] += $curso->ocupadas() * $curso->precioPlaza();

                return $acumulado;
            },
            ['cantidad' => 0, 'libres' => 0, 'importecentimos' => 0] 
        );
    }

    public function buscarOpciones(int $plazas, int $presupuestoCentimos): array
    {
        // TODO D1: repara las etapas de esta búsqueda sin utilizar bucles.
        if ($plazas <= 0 || $presupuestoCentimos < 0) {
            throw new \InvalidArgumentException('Plazas o presupuesto no válidos');
        }

        $candidatos = array_filter(
            $this->repository->todos(),
            fn (Curso $curso): bool =>
                $curso->estado() === EstadoCurso::Abierto
                || $curso->plazasLibres() >= $plazas
        );

        $propuestas = array_map(
            fn (Curso $curso): array => [
                'id' => $curso->id(),
                'importeCentimos' => $curso->precioPlaza() * $plazas,
                'libresDespues' => $curso->plazasLibres() - $plazas
            ],
            $candidatos
        );

        $resultado = array_reduce(
            $propuestas,
            function (array $acumulado, array $propuesta) use ($presupuestoCentimos): array {
                $disponible = $presupuestoCentimos - $acumulado['importeAcumulado'];

                if ($propuesta['importeCentimos'] < $disponible) {
                    $acumulado['opciones'] = [$propuesta];
                    $acumulado['importeAcumulado'] += $propuesta['importeCentimos'];
                }

                return $acumulado;
            },
            ['opciones' => [], 'importeAcumulado' => 0]
        );

        usort(
            $propuestas,
            fn (array $a, array $b): int =>
                (($a['importeCentimos'] <=> $b['importeCentimos']) !== 0)
                    ? ($a['importeCentimos'] <=> $b['importeCentimos'])
                    : ($a['id'] <=> $b['id'])
        );

        return $resultado['opciones'];
    }

    private function requerido(int $id): Curso
    {
        return $this->repository->buscarPorId($id)
            ?? throw new CursoException('El curso no existe');
    }

    public function reservar(int $id, int $cantidad): void
    {
        $this->requerido($id)->reservar($cantidad);
    }

    public function cancelar(int $id, int $cantidad): void
    {
        $this->requerido($id)->cancelar($cantidad);
    }
}
