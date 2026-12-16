<?php
declare(strict_types=1);

namespace Parque\Soporte;

function guardarRuta(int $id): bool
{
    // B1
    $guardadas = $_SESSION['rutas_guardadas'] ?? [];
    if (in_array($id, $guardadas, true)) {
        return false;
    }

    $guardadas[] = $id;
    $_SESSION['rutas_guardadas'] = $guardadas;
    return true;
}

function guardarFlash(string $mensaje): void
{
    // C1
    $_SESSION['flash'] = $mensaje;
}

function consumirFlash(): ?string
{
    // C2
    $mensaje = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $mensaje;
}
