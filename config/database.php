<?php

class Database {
    private static ?PDO $instance = null;

    private static string $host     = '127.0.0.1';
    private static string $dbname   = 'eshop_db';
    private static string $user     = 'root';
    private static string $password = 'zhje172T18722,??!!qoiuia';

    /**
     * Returns a singleton PDO connection.
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4";
            try {
                self::$instance = new PDO($dsn, self::$user, self::$password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
            }
        }
        return self::$instance;
    }
}
