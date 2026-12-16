<?php
declare(strict_types=1);

namespace Prestamos\Modelo;

enum Estado: string
{
    // C1. Declara los dos casos.
    case Disponible = 'disponible';
    case Retirado = 'retirado';
}
