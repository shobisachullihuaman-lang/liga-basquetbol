<?php
namespace App\Models;

use App\Core\Model;

class Usuario extends Model
{
    protected static string $tabla = 'usuarios';

    public static function porEmail(string $email): ?array
    {
        return self::query('SELECT * FROM usuarios WHERE email = ?', [$email])->fetch() ?: null;
    }
}
