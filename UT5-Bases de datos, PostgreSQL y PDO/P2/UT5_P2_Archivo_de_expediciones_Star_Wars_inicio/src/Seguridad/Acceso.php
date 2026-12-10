<?php

declare(strict_types=1);

namespace Archivo\Seguridad;

use Archivo\Soporte\Vista;
use Archivo\Seguridad\Sesion;

final class Acceso
{
    public static function exigirSesion(): bool
    {
        return self::consultar();
    }

    public static function exigirGestor(): bool
    {
        return self::gestionar();
    }

    public static function esGestor(): bool
    {
        return Sesion::rol() === Sesion::GESTOR;
    }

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
            Vista::error(403, 'Solo para usuarios gestores.');
            return false;
        }

        return true;
    }
}
