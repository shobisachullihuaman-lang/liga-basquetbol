<?php
namespace App\Models;

use App\Core\Model;

class Partido extends Model
{
    protected static string $tabla = 'partidos';

    public static function conEquipos(): array
    {
        return self::query(
            'SELECT p.*, l.nombre AS local, v.nombre AS visitante
             FROM partidos p
             JOIN equipos l ON l.id = p.local_id
             JOIN equipos v ON v.id = p.visitante_id
             ORDER BY p.fecha DESC, p.id DESC'
        )->fetchAll();
    }

    /** Tabla de posiciones calculada a partir de los partidos jugados. */
    public static function posiciones(): array
    {
        $tabla = [];
        foreach (Equipo::todos() as $e) {
            $tabla[$e['id']] = ['nombre' => $e['nombre'], 'pj' => 0, 'pg' => 0, 'pp' => 0, 'pf' => 0, 'pc' => 0];
        }
        foreach (self::conEquipos() as $p) {
            if ($p['puntos_local'] === null) {
                continue;
            }
            $lados = [
                [$p['local_id'], $p['puntos_local'], $p['puntos_visitante']],
                [$p['visitante_id'], $p['puntos_visitante'], $p['puntos_local']],
            ];
            foreach ($lados as [$id, $favor, $contra]) {
                $tabla[$id]['pj']++;
                $tabla[$id][$favor > $contra ? 'pg' : 'pp']++;
                $tabla[$id]['pf'] += $favor;
                $tabla[$id]['pc'] += $contra;
            }
        }
        usort($tabla, fn($a, $b) => [$b['pg'], $b['pf'] - $b['pc']] <=> [$a['pg'], $a['pf'] - $a['pc']]);
        return $tabla;
    }
}
