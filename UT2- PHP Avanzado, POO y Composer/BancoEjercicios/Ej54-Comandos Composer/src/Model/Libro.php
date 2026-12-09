<?php
namespace App\Model;
final class Libro extends Recurso
{
    public function tipo(): string
    {
        return 'libro';
    }
}
