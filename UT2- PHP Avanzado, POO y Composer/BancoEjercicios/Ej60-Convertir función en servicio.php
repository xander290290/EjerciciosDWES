<?php
$datos = [
    ['titulo' => 'Dune', 'paginas' => 412, 'disponible' => true],
    ['titulo' => 'Solaris', 'paginas' => 216, 'disponible' => false],
    ['titulo' => 'Dracula', 'paginas' => 418, 'disponible' => true],
    ['titulo' => 'El Hobbit', 'paginas' => 310, 'disponible' => true],
];
function titulosDisponiblesHasta(array $datos, int $maximo): array
{
    if ($maximo < 1) {
        throw new InvalidArgumentException('El maximo debe ser al menos 1');
    }
    $filtrados = array_filter(
        $datos,
        fn (array $libro): bool =>
            $libro['disponible'] && $libro['paginas'] <= $maximo
    );
    return array_map(
        fn (array $libro): string => $libro['titulo'],
        $filtrados
    );
}
final class Libro
{
    public function __construct(
        private string $titulo,
        private int $paginas,
        private bool $disponible
    ) {
    }
    public function titulo(): string
    {
        return $this->titulo;
    }
    public function paginas(): int
    {
        return $this->paginas;
    }
    public function estaDisponible(): bool
    {
        return $this->disponible;
    }
}
final class CatalogoService
{
    public function __construct(private array $libros)
    {
    }
    public function titulosDisponiblesHasta(int $maximo): array
    {
        if ($maximo < 1) {
            throw new InvalidArgumentException('El maximo debe ser al menos 1');
        }
        $filtrados = array_filter(
            $this->libros,
            fn (Libro $libro): bool =>
                $libro->estaDisponible() && $libro->paginas() <= $maximo
        );
        return array_map(
            fn (Libro $libro): string => $libro->titulo(),
            $filtrados
        );
    }
}
$objetos = array_map(
    fn (array $dato): Libro => new Libro(
        $dato['titulo'],
        $dato['paginas'],
        $dato['disponible']
    ),
    $datos
);
$servicio = new CatalogoService($objetos);
foreach ([400, 500, 100] as $maximo) {
    echo 'Maximo ' . $maximo . ': ' . implode(', ', titulosDisponiblesHasta($datos, $maximo)) . PHP_EOL;
    echo 'Servicio ' . $maximo . ': ' . implode(', ', $servicio->titulosDisponiblesHasta($maximo)) . PHP_EOL;
}
foreach ([true, false] as $objetosActivos) {
    try {
        if ($objetosActivos) {
            $servicio->titulosDisponiblesHasta(0);
        } else {
            titulosDisponiblesHasta($datos, 0);
        }
    } catch (InvalidArgumentException $error) {
        echo $error->getMessage() . PHP_EOL;
    }
}
