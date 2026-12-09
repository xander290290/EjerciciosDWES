<?php
namespace App\Model;
final class Libro
{
    public function __construct(private string $titulo)
    {
    }
    public function titulo(): string
    {
        return $this->titulo;
    }
}
