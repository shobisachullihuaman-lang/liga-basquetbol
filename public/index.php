<?php
declare(strict_types=1);

// Autocarga: App\Models\Equipo -> app/Models/Equipo.php
spl_autoload_register(function (string $clase) {
    $ruta = __DIR__ . '/../app/' . str_replace(['App\\', '\\'], ['', '/'], $clase) . '.php';
    if (is_file($ruta)) {
        require $ruta;
    }
});

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

use App\Controllers\{AuthController, EquipoController, JugadorController, PartidoController, EstadisticaController};

// ruta => [controlador, método, requiere POST]
$rutas = [
    'login' => [AuthController::class, 'login', false],
    'registro' => [AuthController::class, 'registro', false],
    'logout' => [AuthController::class, 'logout', true],
    'equipos' => [EquipoController::class, 'index', false],
    'equipos.guardar' => [EquipoController::class, 'guardar', true],
    'equipos.eliminar' => [EquipoController::class, 'eliminar', true],
    'jugadores' => [JugadorController::class, 'index', false],
    'jugadores.guardar' => [JugadorController::class, 'guardar', true],
    'jugadores.eliminar' => [JugadorController::class, 'eliminar', true],
    'partidos' => [PartidoController::class, 'index', false],
    'partidos.guardar' => [PartidoController::class, 'guardar', true],
    'partidos.eliminar' => [PartidoController::class, 'eliminar', true],
    'estadisticas' => [EstadisticaController::class, 'index', false],
];

$r = is_string($_GET['r'] ?? null) ? $_GET['r'] : 'equipos';
if (!isset($rutas[$r])) {
    http_response_code(404);
    exit('Página no encontrada');
}
[$clase, $metodo, $soloPost] = $rutas[$r];

if (!in_array($r, ['login', 'registro'], true) && empty($_SESSION['usuario'])) {
    header('Location: ?r=login');
    exit;
}
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($soloPost && !$esPost) {
    http_response_code(405);
    exit('Método no permitido');
}
if ($esPost && !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
    http_response_code(403);
    exit('Token inválido');
}

(new $clase())->$metodo();
