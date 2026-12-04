<?php

declare(strict_types=1);

namespace Archivo\Soporte;

final class Entrada
{
    public const MAX_ID = 2147483647;

    public const MAX_TEXTO = 80;

    public static function id(mixed $valor): ?int
    {
        if (!is_string($valor) && !is_int($valor)) {
            return null;
        }

        $id = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => self::MAX_ID],
        ]);

        return $id === false ? null : $id;
    }

    public static function texto(mixed $valor): ?string
    {
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8')) {
            return null;
        }

        $texto = trim($valor);
        $longitud = mb_strlen($texto);

        return $longitud >= 1 && $longitud <= self::MAX_TEXTO ? $texto : null;
    }

    public static function fecha(mixed $valor): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $valor);

        return $fecha !== false && $fecha->format('Y-m-d') === $valor ? $valor : null;
    }
}
