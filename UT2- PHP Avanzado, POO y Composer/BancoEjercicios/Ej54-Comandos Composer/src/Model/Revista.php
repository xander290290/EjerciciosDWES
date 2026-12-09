<?php
namespace App\Model;
final class Revista extends Recurso
{
    public function tipo(): string
    {
        return 'revista';
    }
}
