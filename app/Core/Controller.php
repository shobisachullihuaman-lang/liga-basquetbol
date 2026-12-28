<?php
namespace App\Core;

abstract class Controller
{
    protected function vista(string $nombre, array $datos = []): void
    {
        extract($datos);
        $mensaje = $_SESSION['mensaje'] ?? null;
        unset($_SESSION['mensaje']);
        ob_start();
        require __DIR__ . "/../../views/$nombre.php";
        $contenido = ob_get_clean();
        require __DIR__ . '/../../views/layout.php';
    }

    protected function redirigir(string $ruta, ?string $mensaje = null): never
    {
        if ($mensaje) {
            $_SESSION['mensaje'] = $mensaje;
        }
        header("Location: ?r=$ruta");
        exit;
    }

    protected function campo(string $nombre): string
    {
        $v = $_POST[$nombre] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    protected function id(): int
    {
        return (int) ($_GET['id'] ?? 0);
    }
}
