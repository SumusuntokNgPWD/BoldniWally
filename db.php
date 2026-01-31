<?php
class DbConnection {
    private static ?PDO $conn = null;

    public static function connect(): PDO {
        if (self::$conn === null) {
            $host = "localhost";
            $db   = "book";
            $user = "root";
            $pass = "";
            $charset = "utf8mb4";

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            self::$conn = new PDO($dsn, $user, $pass, $options);
        }
        return self::$conn;
    }
}
?>
