<?php

declare(strict_types=1);

namespace Archivo\Modelo;

final readonly class NuevaExpedicion
{
    public function __construct(
        public string $nombre,
        public string $fechaSalida,
        public int $baseId,
        public int $faccionId,
        public int $naveId,
        public array $tripulacion,
    ) {
    }
}
