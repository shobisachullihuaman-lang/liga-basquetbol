<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipo;
use App\Models\Partido;
use DateTime;

class PartidoController extends Controller
{
    public function index(): void
    {
        $this->vista('partidos/index', [
            'partidos' => Partido::conEquipos(),
            'equipos' => Equipo::todos(),
            'editar' => Partido::buscar($this->id()),
        ]);
    }

    public function guardar(): void
    {
        $local = (int) $this->campo('local_id');
        $visita = (int) $this->campo('visitante_id');
        $fecha = $this->campo('fecha');
        $pl = $this->campo('puntos_local');
        $pv = $this->campo('puntos_visitante');

        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$d || $d->format('Y-m-d') !== $fecha) {
            $this->redirigir('partidos', 'Fecha inválida.');
        }
        if ($local === $visita || !Equipo::buscar($local) || !Equipo::buscar($visita)) {
            $this->redirigir('partidos', 'Elige dos equipos distintos.');
        }
        // Ambos vacíos = partido programado. En básquet no hay empates.
        if ($pl === '' && $pv === '') {
            $pl = $pv = null;
        } elseif (!ctype_digit($pl) || !ctype_digit($pv) || (int) $pl === (int) $pv) {
            $this->redirigir('partidos', 'Marcador inválido: ingresa ambos puntajes y sin empate.');
        }

        $datos = ['local_id' => $local, 'visitante_id' => $visita, 'fecha' => $fecha,
                  'puntos_local' => $pl, 'puntos_visitante' => $pv];
        $this->id() ? Partido::actualizar($this->id(), $datos) : Partido::crear($datos);
        $this->redirigir('partidos', 'Partido guardado.');
    }

    public function eliminar(): void
    {
        Partido::eliminar($this->id());
        $this->redirigir('partidos', 'Partido eliminado.');
    }
}
