<?php

declare(strict_types=1);

// Prueba de reversión del apartado 8.5. Ejecutar desde la raíz: php prueba_reversion.php

use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Servicio\ExpedicionServicio;

require __DIR__ . '/config/arranque.php';
$factoria = require __DIR__ . '/config/factoria.php';

$pdo = $factoria->crear();
$servicio = new ExpedicionServicio($pdo);
$repositorio = new ExpedicionRepositorio($pdo);

$datos = [
    'nombre' => 'Nombre que no debe guardarse',
    'fecha_salida' => '2186-04-04',
    'base_id' => 1,
    'faccion_id' => 1,
    'nave_id' => 1,
    'participaciones' => [
        ['personaje_id' => 1, 'cometido' => 'Coordinación'],
        ['personaje_id' => 9999, 'cometido' => 'Personaje inexistente'],
    ],
];

// 1. Edición de la expedición 1 con un tripulante inexistente en la segunda fila.
$antes = [$repositorio->buscar(1)['nombre'], $repositorio->listarTripulacion(1)];
try {
    $servicio->guardar($datos, 1);
    echo "FALLO: la edición no lanzó ninguna excepción.\n";
} catch (PDOException $e) {
    echo 'Edición rechazada (SQLSTATE ' . $e->getCode() . ").\n";
}
$despues = [$repositorio->buscar(1)['nombre'], $repositorio->listarTripulacion(1)];
echo $antes === $despues
    ? "OK: se conservan el nombre «{$despues[0]}» y " . count($despues[1]) . " participaciones.\n"
    : "FALLO: la expedición 1 ha cambiado.\n";

// 2. Alta con el mismo error: la expedición no debe quedar registrada.
$total = static fn (): int => (int) $pdo->query('SELECT count(*) FROM expediciones')->fetchColumn();
$expedicionesAntes = $total();
try {
    $servicio->guardar($datos, null);
    echo "FALLO: el alta no lanzó ninguna excepción.\n";
} catch (PDOException $e) {
    echo 'Alta rechazada (SQLSTATE ' . $e->getCode() . ").\n";
}
echo $total() === $expedicionesAntes
    ? "OK: la nueva expedición no ha quedado registrada ($expedicionesAntes expediciones).\n"
    : "FALLO: se ha registrado la expedición.\n";
