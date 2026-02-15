<?php

class Database
{
    private static $conn = null;

    public static function connect()
    {
        if (self::$conn === null) {

            try {
                self::$conn = new PDO(
                    "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );

            } catch (PDOException $e) {
                die("DB Error: " . $e->getMessage());
            }
        }

        return self::$conn;
    }
}
