<?php
namespace App\Service;
use App\Model\Libro;
final class CatalogoService
{
    public function mostrar(Libro $libro): string
    {
        return $libro->titulo();
    }
}
