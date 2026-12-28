<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipo;
use App\Models\Jugador;
use PDOException;

class JugadorController extends Controller
{
    public const POSICIONES = ['Base', 'Escolta', 'Alero', 'Ala-pívot', 'Pívot'];

    private function equipo(): array
    {
        return Equipo::buscar((int) ($_GET['equipo'] ?? 0))
            ?? $this->redirigir('equipos', 'Equipo no encontrado.');
    }

    public function index(): void
    {
        $equipo = $this->equipo();
        $editar = Jugador::buscar($this->id());
        $this->vista('jugadores/index', [
            'equipo' => $equipo,
            'jugadores' => Jugador::porEquipo($equipo['id']),
            'editar' => $editar && $editar['equipo_id'] == $equipo['id'] ? $editar : null,
        ]);
    }

    public function guardar(): void
    {
        $equipo = $this->equipo();
        $volver = 'jugadores&equipo=' . $equipo['id'];
        $numero = filter_var($this->campo('numero'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);
        $datos = [
            'equipo_id' => $equipo['id'],
            'nombre' => $this->campo('nombre'),
            'numero' => $numero,
            'posicion' => $this->campo('posicion'),
        ];
        if ($datos['nombre'] === '' || $numero === false || !in_array($datos['posicion'], self::POSICIONES, true)) {
            $this->redirigir($volver, 'Datos inválidos (el número va de 0 a 99).');
        }
        try {
            $this->id() ? Jugador::actualizar($this->id(), $datos) : Jugador::crear($datos);
        } catch (PDOException) {
            $this->redirigir($volver, 'Ese número ya está en uso en el equipo.');
        }
        $this->redirigir($volver, 'Jugador guardado.');
    }

    public function eliminar(): void
    {
        $equipo = $this->equipo();
        Jugador::eliminar($this->id());
        $this->redirigir('jugadores&equipo=' . $equipo['id'], 'Jugador eliminado.');
    }
}
