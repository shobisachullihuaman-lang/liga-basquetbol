<?php
namespace App\Models;

use App\Core\Model;

class Jugador extends Model
{
    protected static string $tabla = 'jugadores';

    public static function porEquipo(int $equipoId): array
    {
        return self::query('SELECT * FROM jugadores WHERE equipo_id = ? ORDER BY numero', [$equipoId])->fetchAll();
    }
}
