<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipo;
use PDOException;

class EquipoController extends Controller
{
    public function index(): void
    {
        $this->vista('equipos/index', [
            'equipos' => Equipo::todos(),
            'editar' => Equipo::buscar($this->id()),
        ]);
    }

    public function guardar(): void
    {
        $datos = ['nombre' => $this->campo('nombre'), 'ciudad' => $this->campo('ciudad')];
        if (in_array('', $datos, true)) {
            $this->redirigir('equipos', 'Nombre y ciudad son obligatorios.');
        }
        try {
            $this->id() ? Equipo::actualizar($this->id(), $datos) : Equipo::crear($datos);
        } catch (PDOException) {
            $this->redirigir('equipos', 'Ya existe un equipo con ese nombre.');
        }
        $this->redirigir('equipos', 'Equipo guardado.');
    }

    public function eliminar(): void
    {
        if (Equipo::tienePartidos($this->id())) {
            $this->redirigir('equipos', 'No se puede eliminar: el equipo tiene partidos registrados.');
        }
        Equipo::eliminar($this->id());
        $this->redirigir('equipos', 'Equipo eliminado.');
    }
}
