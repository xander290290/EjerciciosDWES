<?php

declare(strict_types=1);

namespace Archivo\Seguridad;

use Archivo\Soporte\Vista;

final class Acceso
{
    public static function exigirSesion(): bool
    {
        if (Sesion::rol() === null) {
            Vista::redirigir('/sesion.php');
            return false;
        }

        return true;
    }

    public static function exigirGestor(): bool
    {
        if (!self::exigirSesion()) {
            return false;
        }

        if (!self::esGestor()) {
            Vista::error(403, 'Esta operación está reservada a la cuenta de gestión.');
            return false;
        }

        return true;
    }

    public static function esGestor(): bool
    {
        return Sesion::rol() === Sesion::GESTOR;
    }
}
