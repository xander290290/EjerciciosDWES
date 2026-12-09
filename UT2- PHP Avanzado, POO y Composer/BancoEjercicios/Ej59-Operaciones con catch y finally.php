<?php
class OperacionBibliotecaException extends RuntimeException
{
}
final class LibroNoDisponibleException extends OperacionBibliotecaException
{
}
final class Libro
{
    public function __construct(
        private string $titulo,
        private bool $disponible
    ) {
    }
    public function estaDisponible(): bool
    {
        return $this->disponible;
    }
    public function prestar(): void
    {
        if (!$this->disponible) {
            throw new LibroNoDisponibleException('El libro no esta disponible');
        }
        $this->disponible = false;
    }
}
$libros = [
    10 => new Libro('Dune', true),
    20 => new Libro('Solaris', false),
];
function prestarPorId(array $libros, int $id): void
{
    if ($id <= 0) {
        throw new InvalidArgumentException('El id debe ser positivo');
    }
    if (!isset($libros[$id])) {
        throw new OperacionBibliotecaException('Libro no encontrado');
    }
    $libros[$id]->prestar();
}
foreach ([10, 10, 20, 99, 0] as $id) {
    try {
        prestarPorId($libros, $id);
        echo 'Prestamo realizado' . PHP_EOL;
    } catch (LibroNoDisponibleException $error) {
        echo 'Id ' . $id . ': ' . $error->getMessage() . PHP_EOL;
    } catch (OperacionBibliotecaException $error) {
        echo 'Id ' . $id . ': ' . $error->getMessage() . PHP_EOL;
    } catch (InvalidArgumentException $error) {
        echo 'Id ' . $id . ': ' . $error->getMessage() . PHP_EOL;
    } finally {
        echo 'Fin de operacion ' . $id . PHP_EOL;
    }
}
echo 'Dune: ' . ($libros[10]->estaDisponible() ? 'disponible' : 'prestado') . PHP_EOL;
echo 'Solaris: ' . ($libros[20]->estaDisponible() ? 'disponible' : 'prestado') . PHP_EOL;
