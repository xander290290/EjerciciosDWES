<?php

declare(strict_types=1);

namespace Archivo\Soporte;

use DateTimeImmutable;

final class Entrada
{
    public const MAX_ID = 2147483647;
    public const MAX_TEXTO = 80;

    public static function id(mixed $valor): ?int
    {
        if (is_int($valor)) {
            return $valor >= 1 && $valor <= self::MAX_ID ? $valor : null;
        }

        if (!is_string($valor) || preg_match('/^[1-9][0-9]{0,9}$/', $valor) !== 1) {
            return null;
        }

        $id = (int) $valor;

        return $id <= self::MAX_ID ? $id : null;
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
        if (!is_string($valor) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor) !== 1) {
            return null;
        }

        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);

        return $fecha !== false && $fecha->format('Y-m-d') === $valor ? $valor : null;
    }
}
