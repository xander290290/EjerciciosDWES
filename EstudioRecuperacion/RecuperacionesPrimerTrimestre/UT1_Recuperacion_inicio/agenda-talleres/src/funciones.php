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
    return $prefijo . $id;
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
    // B1. Lee y normaliza los cuatro filtros.
    $limpios = [];
    foreach (['categoria', 'q', 'solo', 'orden'] as $clave) {
        $valor = $get[$clave] ?? '';
        // Un array (por ejemplo q[]=luz) se trata como si no hubiera llegado.
        $limpios[$clave] = is_string($valor) ? mb_strtolower(trim($valor), 'UTF-8') : '';
    }

    return [
        'categoria' => in_array($limpios['categoria'], ['foto', 'audio'], true) ? $limpios['categoria'] : 'todas',
        'q' => $limpios['q'],
        'solo' => $limpios['solo'] === '1' ? '1' : '0',
        'orden' => $limpios['orden'] === 'precio' ? 'precio' : 'fecha',
    ];
}

function estado(array $taller, DateTimeImmutable $hoy): string
{
    // B2. Combina la fecha de referencia y las plazas.
    if ($hoy < dia($taller['desde'])) {
        return 'Próximo';
    }
    if ($hoy > dia($taller['hasta'])) {
        return 'Cerrado';
    }

    return $taller['plazas'] === 0 ? 'Completo' : 'Abierto';
}

function diasParaCerrar(array $taller, DateTimeImmutable $hoy): ?int
{
    // B2. Devuelve los días restantes si el taller está abierto.
    if (estado($taller, $hoy) !== 'Abierto') {
        return null;
    }

    return (int) $hoy->diff(dia($taller['hasta']))->days;
}

function vaAntes(array $a, array $b, string $orden): bool
{
    // B2. Compara dos talleres por los tres criterios, en el orden pedido.
    $claves = $orden === 'precio' ? ['precio', 'fecha', 'id'] : ['fecha', 'precio', 'id'];
    foreach ($claves as $clave) {
        if ($a[$clave] !== $b[$clave]) {
            return $a[$clave] < $b[$clave];
        }
    }
    return false;
}

function seleccionar(array $talleres, array $filtros, DateTimeImmutable $hoy): array
{
    // B2. Filtra, añade el estado y ordena.
    $filas = [];
    foreach ($talleres as $taller) {
        if ($filtros['categoria'] !== 'todas' && $taller['categoria'] !== $filtros['categoria']) {
            continue;
        }

        $titulo = mb_strtolower($taller['titulo'], 'UTF-8');
        $sala = mb_strtolower($taller['sala'], 'UTF-8');
        if (!str_contains($titulo, $filtros['q']) && !str_contains($sala, $filtros['q'])) {
            continue;
        }

        $taller['estado'] = estado($taller, $hoy);
        if ($filtros['solo'] === '1' && $taller['estado'] !== 'Abierto') {
            continue;
        }
        $filas[] = $taller;
    }

    // Ordenación por inserción: coloca cada fila en su sitio entre las anteriores.
    for ($i = 1; $i < count($filas); $i++) {
        $actual = $filas[$i];
        $j = $i - 1;
        while ($j >= 0 && vaAntes($actual, $filas[$j], $filtros['orden'])) {
            $filas[$j + 1] = $filas[$j];
            $j--;
        }
        $filas[$j + 1] = $actual;
    }

    return $filas;
}

function resumen(array $filas): array
{
    // B4. Cuenta las filas por estado y prepara la lista reducida.
    $porEstado = ['Próximo' => 0, 'Abierto' => 0, 'Completo' => 0, 'Cerrado' => 0];
    $talleres = [];
    foreach ($filas as $fila) {
        $porEstado[$fila['estado']]++;
        $talleres[] = [
            'id' => $fila['id'],
            'titulo' => $fila['titulo'],
            'estado' => $fila['estado'],
        ];
    }

    return [
        'total' => count($filas),
        'porEstado' => $porEstado,
        'talleres' => $talleres,
    ];
}
