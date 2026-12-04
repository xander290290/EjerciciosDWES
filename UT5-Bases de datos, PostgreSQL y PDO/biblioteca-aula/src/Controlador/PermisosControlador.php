<?php

declare(strict_types=1);

namespace App\Controlador;

use App\Service\AuthorizationService;

use function App\Soporte\soloMetodos;

final class PermisosControlador extends Controlador
{
    public function mostrar(): void
    {
        soloMetodos(['GET']);
        $usuario = $this->exigirUsuario();
        $permisos = new AuthorizationService();
        if (!$permisos->puedeGestionarLibros($usuario)) {

            http_response_code(403);
            exit("Acceso denegado");
        }
        $libros = $this->app['libros']->buscarTodos();
        $autores = $this->app['opciones']->autores();
        $generos = $this->app['opciones']->generos();
        $this->vista('gestion', compact('libros', 'autores', 'generos'));
    }
}
