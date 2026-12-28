<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Partido;

class EstadisticaController extends Controller
{
    public function index(): void
    {
        $this->vista('estadisticas/index', ['posiciones' => Partido::posiciones()]);
    }
}
