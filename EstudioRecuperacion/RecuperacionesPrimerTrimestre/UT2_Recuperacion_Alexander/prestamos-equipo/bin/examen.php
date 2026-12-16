<?php
declare(strict_types=1);

use Prestamos\Modelo\PrestamoException;
use Prestamos\Repositorio\EquiposEnMemoria;
use Prestamos\Servicio\Lotes;
use Prestamos\Servicio\Opciones;

require dirname(__DIR__) . '/vendor/autoload.php';

$equipos = new EquiposEnMemoria();
$opciones = new Opciones($equipos);
$lotes = new Lotes($equipos);

$lineas = [
    ['id' => 21, 'unidades' => 2],
    ['id' => 22, 'unidades' => 1],
    ['id' => 21, 'unidades' => 1],
    ['id' => 22, 'unidades' => 1],
];

$caso = $argv[1] ?? 'opciones';
try {
    $resultado = match ($caso) {
        'opciones' => $opciones->buscar(1, 800, true),
        'cotizar' => $lotes->cotizar($lineas, 5500, true),
        'confirmar' => $lotes->confirmar($lineas, 5500, true),
        'presupuesto' => $lotes->confirmar($lineas, 5499, true),
        'exceso' => $lotes->confirmar([['id' => 21, 'unidades' => 2], ['id' => 21, 'unidades' => 5]], 9000, true),
        default => throw new InvalidArgumentException('Caso de prueba desconocido.'),
    };
    echo json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), PHP_EOL;
} catch (InvalidArgumentException | PrestamoException $error) {
    echo $error::class, ' - ', $error->getMessage(), PHP_EOL;
}
foreach ($equipos->todos() as $equipo) {
    echo $equipo->id, ': ', $equipo->libres(), ' libres', PHP_EOL;
}
