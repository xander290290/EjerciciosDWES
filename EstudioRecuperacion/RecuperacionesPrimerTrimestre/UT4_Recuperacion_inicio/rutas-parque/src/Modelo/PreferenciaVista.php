<?php
declare(strict_types=1);

namespace Parque\Modelo;

final class PreferenciaVista
{
    public const NOMBRE = 'vista_rutas';
    public const VALORES = ['detalle', 'resumen'];

    public static function leer(mixed $valor): string
    {
        // A1
        return in_array($valor, self::VALORES, true) ? $valor : 'detalle';
    }

    public static function guardar(mixed $valor): void
    {
        // A2
        if (!in_array($valor, self::VALORES, true)) {
            return;
        }

        setcookie(self::NOMBRE, $valor, [
            'expires' => time() + 7 * 24 * 60 * 60,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
