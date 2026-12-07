<?php
final class Autor
{
    public readonly string $nombre;
    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }
}
$autor = new Autor('Frank Herbert');
$autor->nombre = 'Isaac Asimov';
