<?php

declare(strict_types=1);

namespace Archivo\Soporte;

final class Peticion
{
    public static function permitir(string $metodo, string ...$permitidos): bool
    {
        if (in_array($metodo, $permitidos, true)) {
            return true;
        }

        header('Allow: ' . implode(', ', $permitidos));
        Vista::error(405, 'La petición debe ser ' . implode(' o ', $permitidos) . '.');

        return false;
    }
}
