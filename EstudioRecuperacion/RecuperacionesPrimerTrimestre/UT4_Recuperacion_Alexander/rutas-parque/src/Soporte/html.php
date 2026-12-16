<?php
declare(strict_types=1);

namespace Parque\Soporte;

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
