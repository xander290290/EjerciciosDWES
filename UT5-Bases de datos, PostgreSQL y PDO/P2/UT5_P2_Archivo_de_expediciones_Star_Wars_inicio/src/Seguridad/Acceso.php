<?php

declare(strict_types=1);

namespace Archivo\Seguridad;

use Archivo\Soporte\Vista;

final class Acceso
{
    public static function consultar(): bool
    {
        if (Sesion::rol() === null) {
            Vista::redirigir('/sesion.php');
            return false;
        }

        return true;
    }

    public static function gestionar(): bool
    {
        if (!self::consultar()) {
            return false;
        }

        if (Sesion::rol() !== Sesion::GESTOR) {
            Vista::error(403, 'Esta operación está reservada al gestor del archivo.');
            return false;
        }

        return true;
    }

    public static function esGestor(): bool
    {
        return Sesion::rol() === Sesion::GESTOR;
    }
}
