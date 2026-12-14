<?php
namespace App\Core;

class Database
{
    public static function connect(): \PDO
    {
        $dsn = "mysql:host=localhost;dbname=edumanage;charset=utf8mb4";

        return new \PDO($dsn, "root", "", [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
}