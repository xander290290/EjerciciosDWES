<?php
declare(strict_types=1);

function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

function etiqueta(int $id, string $prefijo): string
{
    // B5. Usa el prefijo recibido como argumento local.
    return (string) 'Código: '. $prefijo . $id;
}

function idDeConsulta(array $get): ?int
{
    $valor = $get['id'] ?? '';
    if (!is_string($valor) || !ctype_digit($valor)) {
        return null;
    }

    $id = (int) $valor;
    return $id > 0 && (string) $id === $valor ? $id : null;
}

function filtros(array $get): array
{
    $categoria = $get['categoria'] == 'foto' || $get['categoria'] == 'audio'?? 'todas';
    $q = $get['q']?? '';
    $solo = $get['solo']?? 0;
    $orden = $get['orden'] == 'precio'? 'precio':'fecha';

    $q = mb_strtolower(trim($q), 'UTF-8');

    return ['categoria' => $categoria, 'q' => $q, 'solo' => $solo, 'orden' => $orden];
}

function estado(array $taller, DateTimeImmutable $hoy): string
{
    // B2. Combina la fecha de referencia y las plazas.
    $desde = $taller['desde'];
    $hasta = $taller['hasta'];
    if ($hoy<=$desde){
        return 'Próximo';
    } elseif ($hoy>=$hasta){
        return 'Cerrado';
    }
    if ($taller['plazas']>0){
        return 'Abierto';
    } else {
        return 'Completo';
    }
}

function diasParaCerrar(array $taller, DateTimeImmutable $hoy): ?int
{
    // B2. Devuelve los días restantes si el taller está abierto.
    if (estado($taller, $hoy) == 'Abierto'){
        $fechaCierrre = new DateTimeImmutable($taller['hasta']);
        $diferencia = (int) $hoy->diff($fechaCierrre)->format('days');
        return $diferencia;
    }
    return null;
}

function seleccionar(array $talleres, array $filtros, DateTimeImmutable $hoy): array
{
    // B2. Filtra, añade el estado y ordena.
    
    return ['estado' => 'estado'];
}

function resumen(array $filas): array
{
    // B4. Cuenta las filas por estado y prepara la lista reducida.
    return array_reduce(
        $filas,
        function (array $fila){
            'total' 
        }
    );
    return [
        'total' => 0,
        'porEstado' => ['Próximo' => 0, 'Abierto' => 0, 'Completo' => 0, 'Cerrado' => 0],
        'talleres' => [],
    ];
}
