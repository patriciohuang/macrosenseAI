<?php
namespace App\Framework;

use App\Config;
use PDO;
use PDOException;

class Repository
{
    private static ?PDO $connection = null;

    protected function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                $dsn = 'mysql:host=' . Config::DB_SERVER_NAME
                     . ';dbname=' . Config::DB_NAME
                     . ';charset=utf8mb4';

                self::$connection = new PDO($dsn, Config::DB_USERNAME, Config::DB_PASSWORD);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                http_response_code(500);
                die(json_encode(['error' => 'Database connection failed']));
            }
        }
        return self::$connection;
    }
}