<?php

declare(strict_types=1);

namespace App\Controlador;

use App\Service\LibrosService;
use DomainException;

use function App\Soporte\redirigir;
use function App\Soporte\soloMetodos;

final class LibrosControlador extends Controlador
{
    public function mostrar(): void
    {
        $error = null;
        if (soloMetodos(['GET', 'POST']) === 'POST') {
            $titulo = is_string($_POST['titulo'] ?? null) ? trim($_POST['titulo']) : '';
            $autorId = $this->entero($_POST['autor_id'] ?? null);
            $generoId = $this->entero($_POST['genero_id'] ?? null);
            $paginas = $this->entero($_POST['paginas'] ?? null);
            $disponible = isset($_POST['disponible']);

            try {
                if ($autorId === null || $generoId === null || $paginas === null) {
                    throw new DomainException('Revisa autor, género y páginas.');
                }
                $servicio = new LibrosService($this->app['libros'], $this->app['opciones']);
                $id = $servicio->registrar($titulo, $autorId, $generoId, $paginas, $disponible);
                $_SESSION['flash'] = "Libro creado con ID $id";
                redirigir('index.php');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }

        $autores = $this->app['opciones']->autores();
        $generos = $this->app['opciones']->generos();
        $this->vista('libros', compact('error', 'autores', 'generos'));
    }

    public function editar(): void
    {
        soloMetodos(['POST']);
        $this->exigirGestor();

        $id = $this->entero($_POST['id'] ?? null);
        $paginas = $this->entero($_POST['paginas'] ?? null);
        $titulo = is_string($_POST['titulo'] ?? null) ? $_POST['titulo'] : '';
        if ($id === null || $paginas === null) {
            http_response_code(400);
            exit('Datos de libro no válidos');
        }

        try {
            $servicio = new LibrosService($this->app['libros']);
            if (!$servicio->editar($id, $titulo, $paginas)) {
                http_response_code(404);
                exit('Libro no encontrado');
            }
            $_SESSION['flash'] = 'Libro actualizado';
        } catch (DomainException $e) {
            $_SESSION['flash'] = $e->getMessage();
        }
        redirigir('edicion.php');
    }

    public function eliminar(): void
    {
        soloMetodos(['POST']);
        $this->exigirGestor();

        $id = $this->entero($_POST['id'] ?? null);
        if ($id === null) {
            http_response_code(400);
            exit('ID de libro no válido');
        }

        try {
            $servicio = new LibrosService($this->app['libros']);
            if (!$servicio->eliminar($id)) {
                http_response_code(404);
                exit('Libro no encontrado');
            }
            $_SESSION['favoritos'] = array_values(array_diff($_SESSION['favoritos'] ?? [], [$id]));
            $_SESSION['flash'] = 'Libro eliminado';
        } catch (DomainException $e) {
            $_SESSION['flash'] = $e->getMessage();
        }
        redirigir('index.php');
    }

    private function exigirGestor(): void
    {
        if (!$this->exigirUsuario()->puedeGestionarLibros()) {
            http_response_code(403);
            exit('Acceso denegado');
        }
    }

    private function entero(mixed $entrada): ?int
    {
        if (!is_string($entrada)) {
            return null;
        }
        $valor = filter_var($entrada, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]);
        return $valor === false ? null : $valor;
    }
}
