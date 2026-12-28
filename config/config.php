<?php
// Para cambiar credenciales, crea config/config.local.php (no se sube a Git).
$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    return require $local;
}
return [
    'dsn'  => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=liga;charset=utf8mb4',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
];
