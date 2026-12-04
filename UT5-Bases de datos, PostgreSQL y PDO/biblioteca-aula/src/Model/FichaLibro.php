<?php

declare(strict_types=1);

namespace App\Model;

final class FichaLibro
{
    public function __construct(
        public readonly int $id,
        public readonly string $titulo,
    ) {}
}
