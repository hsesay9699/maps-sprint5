<?php
function db(): PDO {
    $local = __DIR__.'/config.local.php';
    $c = is_file($local) ? require $local : [];
    $host = getenv('DB_HOST') ?: ($c['host'] ?? '127.0.0.1');
    $name = getenv('DB_NAME') ?: ($c['name'] ?? 'maps');
    $user = getenv('DB_USER') ?: ($c['user'] ?? 'maps_app');
    $password = getenv('DB_PASSWORD');
    if ($password === false) $password = $c['password'] ?? '';
    return new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4",$user,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
}
