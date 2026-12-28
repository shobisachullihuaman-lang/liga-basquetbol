<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $u = Usuario::porEmail($this->campo('email'));
            if ($u && password_verify($this->campo('password'), $u['password'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = ['id' => $u['id'], 'nombre' => $u['nombre']];
                $this->redirigir('equipos');
            }
            $this->redirigir('login', 'Correo o contraseña incorrectos.');
        }
        $this->vista('auth/login');
    }

    public function registro(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $this->campo('nombre');
            $email = $this->campo('email');
            $clave = $this->campo('password');
            if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($clave) < 8) {
                $this->redirigir('registro', 'Completa los datos (contraseña de 8 caracteres o más).');
            }
            if (Usuario::porEmail($email)) {
                $this->redirigir('registro', 'Ese correo ya está registrado.');
            }
            Usuario::crear(['nombre' => $nombre, 'email' => $email, 'password' => password_hash($clave, PASSWORD_DEFAULT)]);
            $this->redirigir('login', 'Cuenta creada. Inicia sesión.');
        }
        $this->vista('auth/registro');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ?r=login');
    }
}
