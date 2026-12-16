<?php
declare(strict_types=1);

namespace Parque\Controlador;

use Parque\Modelo\{Catalogo, PreferenciaVista};
use function Parque\Soporte\{consumirFlash, guardarFlash, guardarRuta};

final class RutasControlador
{
    public function ejecutar(): void
    {
        session_name('PARQUEUT4');
        session_start([
            'use_strict_mode' => 1,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        $token = $_SESSION['csrf'];
        $metodo = $_SERVER['REQUEST_METHOD'];

        if ($metodo === 'POST') {
            $enviado = $_POST['csrf'] ?? null;
            if (!is_string($enviado) || !hash_equals($token, $enviado)) {
                http_response_code(403);
                return;
            }

            $this->procesarFormulario();
            header('Location: /index.php', true, 303);
            return;
        }

        if ($metodo !== 'GET') {
            http_response_code(405);
            header('Allow: GET, POST');
            return;
        }

        $modo = PreferenciaVista::leer($_COOKIE[PreferenciaVista::NOMBRE] ?? null);
        $rutas = Catalogo::RUTAS;
        $guardadas = $_SESSION['rutas_guardadas'] ?? [];
        $aviso = consumirFlash();

        require dirname(__DIR__, 2) . '/vistas/rutas.php';
    }

    private function procesarFormulario(): void
    {
        $accion = $_POST['accion'] ?? null;
        if ($accion === 'preferencia') {
            PreferenciaVista::guardar($_POST['vista'] ?? null);
            return;
        }

        if ($accion === 'guardar') {
            $id = Catalogo::idValido($_POST['id'] ?? null);
            if ($id !== null && guardarRuta($id)) {
                guardarFlash('Ruta guardada.');
            }
        }
    }
}
