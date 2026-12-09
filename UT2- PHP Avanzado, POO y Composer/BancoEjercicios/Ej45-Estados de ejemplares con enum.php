<?php
enum EstadoEjemplar: string
{
    case Disponible = 'disponible';
    case Prestado = 'prestado';
    case Perdido = 'perdido';
}
final class Ejemplar
{
    public function __construct(
        private string $codigo,
        private EstadoEjemplar $estado = EstadoEjemplar::Disponible
    ) {
    }
    public function codigo(): string
    {
        return $this->codigo;
    }
    public function estado(): EstadoEjemplar
    {
        return $this->estado;
    }
    public function cambiarEstado(EstadoEjemplar $estado): void
    {
        $this->estado = $estado;
    }
}
$ejemplares = [
    new Ejemplar('E-01'),
    new Ejemplar('E-02', EstadoEjemplar::Prestado),
    new Ejemplar('E-03', EstadoEjemplar::Perdido),
];
foreach ($ejemplares as $ejemplar) {
    echo $ejemplar->codigo() . ' - ' . $ejemplar->estado()->name . ' - ' . $ejemplar->estado()->value . PHP_EOL;
}
$disponibles = array_filter(
    $ejemplares,
    fn (Ejemplar $ejemplar): bool => $ejemplar->estado() === EstadoEjemplar::Disponible
);
foreach ($disponibles as $ejemplar) {
    echo $ejemplar->codigo() . PHP_EOL;
}
foreach (['prestado', 'perdido', 'reservado'] as $entrada) {
    $estado = EstadoEjemplar::tryFrom($entrada);
    if ($estado === null) {
        echo 'Estado no valido' . PHP_EOL;
    } else {
        $ejemplares[0]->cambiarEstado($estado);
    }
    echo 'Estado actual: ' . $ejemplares[0]->estado()->value . PHP_EOL;
}
foreach (EstadoEjemplar::cases() as $estado) {
    echo $estado->name . ' - ' . $estado->value . PHP_EOL;
}
$totales = [
    EstadoEjemplar::Disponible->value => 0,
    EstadoEjemplar::Prestado->value => 0,
    EstadoEjemplar::Perdido->value => 0,
];
foreach ($ejemplares as $ejemplar) {
    $totales[$ejemplar->estado()->value]++;
}
echo 'Disponibles: ' . $totales['disponible'] . PHP_EOL;
echo 'Prestados: ' . $totales['prestado'] . PHP_EOL;
echo 'Perdidos: ' . $totales['perdido'] . PHP_EOL;
