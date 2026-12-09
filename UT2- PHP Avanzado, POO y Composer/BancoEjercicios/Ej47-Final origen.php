<?php
abstract class RecursoBiblioteca
{
    final public function origen(): string
    {
        return 'Biblioteca';
    }
}
final class RecursoConcreto extends RecursoBiblioteca
{
    public function origen(): string
    {
        return 'Otro';
    }
    public function tipo(): string
    {
        return 'recurso';
    }
}
