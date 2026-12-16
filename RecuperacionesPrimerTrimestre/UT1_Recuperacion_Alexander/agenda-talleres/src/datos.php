<?php
declare(strict_types=1);

function dia(string $fecha): DateTimeImmutable
{
    return new DateTimeImmutable($fecha, new DateTimeZone('Europe/Madrid'));
}

function talleres(): array
{
    return [
        ['id' => 105, 'titulo' => 'Luz de estudio', 'categoria' => 'foto', 'sala' => 'Estudio Sur',
         'precio' => 1500, 'plazas' => 0, 'fecha' => '2027-01-26', 'desde' => '2027-01-14', 'hasta' => '2027-01-24'],
        ['id' => 104, 'titulo' => 'Radio en directo', 'categoria' => 'audio', 'sala' => 'Aula Norte',
         'precio' => 1200, 'plazas' => 8, 'fecha' => '2027-02-02', 'desde' => '2027-01-21', 'hasta' => '2027-01-26'],
        ['id' => 101, 'titulo' => 'Luz nocturna', 'categoria' => 'foto', 'sala' => 'Estudio Sur',
         'precio' => 1500, 'plazas' => 3, 'fecha' => '2027-01-26', 'desde' => '2027-01-18', 'hasta' => '2027-01-24'],
        ['id' => 103, 'titulo' => 'Sonido directo', 'categoria' => 'audio', 'sala' => 'Aula Norte',
         'precio' => 900, 'plazas' => 6, 'fecha' => '2027-01-25', 'desde' => '2027-01-10', 'hasta' => '2027-01-19'],
        ['id' => 106, 'titulo' => 'Encuadre y luz', 'categoria' => 'foto', 'sala' => 'Estudio Sur',
         'precio' => 1500, 'plazas' => 2, 'fecha' => '2027-01-26', 'desde' => '2027-01-16', 'hasta' => '2027-01-20'],
        ['id' => 102, 'titulo' => 'Retrato de barrio', 'categoria' => 'foto', 'sala' => 'Aula Norte',
         'precio' => 1500, 'plazas' => 5, 'fecha' => '2027-01-27', 'desde' => '2027-01-20', 'hasta' => '2027-01-25'],
    ];
}

function tallerPorId(array $talleres, int $id): ?array
{
    foreach ($talleres as $taller) {
        if ($taller['id'] === $id) {
            return $taller;
        }
    }
    return null;
}
