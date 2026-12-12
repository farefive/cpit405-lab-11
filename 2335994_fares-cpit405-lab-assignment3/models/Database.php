<?php
/* Student name: Fares Alhazmy | Student ID: 2335994
 * Creates the one PDO connection used by all the models. */

class Database
{
    private static ?PDO $conn = null;

    public static function connection(): PDO
    {
        if (self::$conn === null) {
            $c = require __DIR__ . "/config.php";
            $dsn = "mysql:host={$c['db_host']};port={$c['db_port']};dbname={$c['db_name']};charset=utf8mb4";
            self::$conn = new PDO($dsn, $c["db_user"], $c["db_pass"]);
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$conn;
    }
}
