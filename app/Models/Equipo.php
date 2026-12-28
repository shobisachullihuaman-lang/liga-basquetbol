<?php
namespace App\Models;

use App\Core\Model;

class Equipo extends Model
{
    protected static string $tabla = 'equipos';

    public static function tienePartidos(int $id): bool
    {
        return (bool) self::query(
            'SELECT COUNT(*) FROM partidos WHERE local_id = ? OR visitante_id = ?', [$id, $id]
        )->fetchColumn();
    }
}
