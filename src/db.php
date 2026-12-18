<?php
// stellt die verbindung zur atenbank her
function db(): PDO
{
    $config = require __DIR__ . '/../config/config.php';

    $dsn = 'mysql:host=' . $config['db_host']
         . ';dbname=' . $config['db_name']
         . ';charset=utf8mb4';

    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

        // /PF90/ deutsche Zeit fuer NOW(), der Container laeuft auf UTC
    $pdo->exec("SET time_zone = 'Europe/Berlin'");
    return $pdo;
}