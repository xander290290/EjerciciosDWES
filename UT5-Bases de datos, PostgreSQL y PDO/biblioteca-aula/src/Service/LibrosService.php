<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\NuevoLibro;
use App\Repository\LibroRepository;
use App\Repository\PdoOpcionesRepository;
use DomainException;
use PDOException;

final class LibrosService
{
    private const VIOLA_UNICO = '23505';
    private const VIOLA_FORANEA = '23503';
    private const VIOLA_RESTRICT = '23001';

    public function __construct(
        private LibroRepository $libros,
        private ?PdoOpcionesRepository $opciones = null,
    ) {}

    public function registrar(string $titulo, int $autorId, int $generoId, int $paginas, bool $disponible): int
    {
        $titulo = $this->validarTitulo($titulo);
        $this->validarPaginas($paginas);

        if ($this->opciones !== null) {
            if (!array_key_exists($autorId, $this->opciones->autores())
                || !array_key_exists($generoId, $this->opciones->generos())) {
                throw new DomainException('Elige un autor y un género de la lista.');
            }
        }

        try {
            return $this->libros->guardar(new NuevoLibro($titulo, $autorId, $generoId, $paginas, $disponible));
        } catch (PDOException $e) {
            throw $this->traducir($e);
        }
    }

    public function editar(int $id, string $titulo, int $paginas): bool
    {
        $titulo = $this->validarTitulo($titulo);
        $this->validarPaginas($paginas);

        try {
            return $this->libros->actualizar($id, $titulo, $paginas);
        } catch (PDOException $e) {
            throw $this->traducir($e);
        }
    }

    public function eliminar(int $id): bool
    {
        try {
            return $this->libros->eliminar($id);
        } catch (PDOException $e) {
            throw $this->traducir($e);
        }
    }

    private function validarTitulo(string $titulo): string
    {
        $titulo = trim($titulo);
        if ($titulo === '' || mb_strlen($titulo) > 300) {
            throw new DomainException('Introduce un título de 1 a 300 caracteres.');
        }
        return $titulo;
    }

    private function validarPaginas(int $paginas): void
    {
        if ($paginas < 1 || $paginas > 10000) {
            throw new DomainException('Las páginas deben estar entre 1 y 10000.');
        }
    }

    private function traducir(PDOException $e): \Throwable
    {
        return match ((string) $e->getCode()) {
            self::VIOLA_UNICO => new DomainException('Ese libro ya existe.'),
            self::VIOLA_FORANEA, self::VIOLA_RESTRICT => new DomainException('No se puede eliminar: el libro tiene préstamos.'),
            default => $e,
        };
    }
}
