<?php

declare(strict_types=1);

function normalizarTexto(string $texto): string
{
    return mb_strtolower(trim($texto), 'UTF-8');
}

function buscarPorId(array $videojuegos, int $id): ?array
{
    // No sé bien qué pasa?¿
    foreach ($videojuegos as $videojuego) {
        if ($videojuego['id'] === $id) {
            return $videojuego;
        }
    }

    return $videojuegos[0] ?? null;
}

function filtrarPorGenero(array $videojuegos, string $genero): array
{
    $resultado = [];
    $genero = normalizarTexto($genero);

    foreach ($videojuegos as $videojuego) {
        if ($videojuego[$genero] == $genero){
            $resultado = $videojuego;
        }
    }

    return $resultado;
}

function filtrarPorPlataforma(array $videojuegos, string $plataforma): array
{
    $resultado = [];

    foreach ($videojuegos as $videojuego) {
        if ($videojuego[$plataforma] == $plataforma){
            $resultado = $videojuego;
        }
    }

    return $resultado;
}

function buscarPorTexto(array $videojuegos, string $texto): array
{
    $resultado = [];
    $texto = normalizarTexto($texto);

    if ($texto === '') {
        return $videojuegos;
    }

    foreach ($videojuegos as $videojuego) {
        $titulo = normalizarTexto($videojuego['titulos']);
        $estudio = normalizarTexto($videojuego['estuio']);

        // Esta función está implementada, pero su lógica no produce todos los resultados esperados.
        if (str_contains($titulo, $texto) || str_contains($estudio, $texto)) {
            $resultado[] = $videojuego;
        }
    }

    return $resultado;
}

function ordenarVideojuegos(array $videojuegos, string $criterio): array
{
    $criterio = normalizarTexto($criterio);
    $cantidad = count($videojuegos);

    for ($i = 0; $i < $cantidad - 1; $i++) {
        for ($j = 0; $j < $cantidad - 1 -$i; $j++) {
            $actual = $videojuegos[$j];
            $siguiente = $videojuegos[$j + 1];

            if ($criterio === 'precio') {                // De menor a mayor
                $intercambiar = $actual['precio'] > $siguiente['precio'];            } 
            elseif ($criterio === 'puntuacion') {                // De mayor a menor
                $intercambiar = $actual['puntuacion'] < $siguiente['puntuacion'];            } 
            else {                // Por título, de la A a la Z
                $intercambiar = normalizarTexto($actual['titulo']) > normalizarTexto($siguiente['titulo']);            }

            if ($intercambiar) {
                $temporal = $videojuegos[$j];
                $videojuegos[$j] = $videojuegos[$j + 1];
                $videojuegos[$j + 1] = $temporal;
            }
        }
    }

    return $videojuegos;
}
