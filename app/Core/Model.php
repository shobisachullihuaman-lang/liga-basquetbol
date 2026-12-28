<?php
namespace App\Core;

use PDOStatement;

abstract class Model
{
    protected static string $tabla;

    protected static function query(string $sql, array $params = []): PDOStatement
    {
        $st = Database::conexion()->prepare($sql);
        $st->execute($params);
        return $st;
    }

    public static function todos(): array
    {
        return self::query('SELECT * FROM ' . static::$tabla . ' ORDER BY nombre')->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        return self::query('SELECT * FROM ' . static::$tabla . ' WHERE id = ?', [$id])->fetch() ?: null;
    }

    // Las claves de $datos las define el controlador, nunca el usuario.
    public static function crear(array $datos): void
    {
        $cols = implode(',', array_keys($datos));
        $marcas = implode(',', array_fill(0, count($datos), '?'));
        self::query('INSERT INTO ' . static::$tabla . " ($cols) VALUES ($marcas)", array_values($datos));
    }

    public static function actualizar(int $id, array $datos): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($datos)));
        self::query('UPDATE ' . static::$tabla . " SET $set WHERE id = ?", [...array_values($datos), $id]);
    }

    public static function eliminar(int $id): void
    {
        self::query('DELETE FROM ' . static::$tabla . ' WHERE id = ?', [$id]);
    }
}
