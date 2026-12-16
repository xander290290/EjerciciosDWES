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
        return $valor == '';
    }

    public static function guardar(mixed $valor): void
    {
        // A2
        
    }
}
