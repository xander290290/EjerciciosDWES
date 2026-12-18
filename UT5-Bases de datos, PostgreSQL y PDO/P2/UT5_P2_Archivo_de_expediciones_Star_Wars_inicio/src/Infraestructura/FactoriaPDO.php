<?php

declare(strict_types=1);

namespace Archivo\Infraestructura;

use PDO;

final class FactoriaPDO
{
    /**
     * @param array{host: string, puerto: string, base: string, usuario: string, contrasena: string} $configuracion
     */
    public function __construct(private readonly array $configuracion)
    {
    }

    public function crear(): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $this->configuracion['host'],
            $this->configuracion['puerto'],
            $this->configuracion['base']
        );

        return new PDO($dsn, $this->configuracion['usuario'], $this->configuracion['contrasena'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
