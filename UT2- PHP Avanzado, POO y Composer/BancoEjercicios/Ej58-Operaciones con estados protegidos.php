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
    public function prestar(): void
    {
        if ($this->estado !== EstadoEjemplar::Disponible) {
            throw new LogicException('Solo se puede prestar un ejemplar disponible');
        }
        $this->estado = EstadoEjemplar::Prestado;
    }
    public function devolver(): void
    {
        if ($this->estado !== EstadoEjemplar::Prestado) {
            throw new LogicException('Solo se puede devolver un ejemplar prestado');
        }
        $this->estado = EstadoEjemplar::Disponible;
    }
    public function marcarPerdido(): void
    {
        if ($this->estado === EstadoEjemplar::Perdido) {
            throw new LogicException('Un ejemplar perdido no puede cambiar de estado');
        }
        $this->estado = EstadoEjemplar::Perdido;
    }
}
$e1 = new Ejemplar('E-01');
$e1->prestar();
echo $e1->codigo() . ': ' . $e1->estado()->value . PHP_EOL;
$e1->devolver();
echo $e1->codigo() . ': ' . $e1->estado()->value . PHP_EOL;
$e1->prestar();
echo $e1->codigo() . ': ' . $e1->estado()->value . PHP_EOL;
$e1->marcarPerdido();
echo $e1->codigo() . ': ' . $e1->estado()->value . PHP_EOL;
try {
    $e1->devolver();
} catch (LogicException $error) {
    echo $error->getMessage() . PHP_EOL;
}
$e2 = new Ejemplar('E-02');
try {
    $e2->devolver();
} catch (LogicException $error) {
    echo $error->getMessage() . PHP_EOL;
}
echo $e1->codigo() . ': ' . $e1->estado()->value . PHP_EOL;
echo $e2->codigo() . ': ' . $e2->estado()->value . PHP_EOL;
