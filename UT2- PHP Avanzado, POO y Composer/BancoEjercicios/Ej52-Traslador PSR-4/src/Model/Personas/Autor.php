<?php
namespace App\Model\Personas;
final class Autor
{
    public function __construct(private string $nombre)
    {
    }
    public function nombre(): string
    {
        return $this->nombre;
    }
}
