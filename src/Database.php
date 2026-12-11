<?php

class Database {
    private $connection;
    private static ?Database $instance = null;

    private function __construct() {
        $env = parse_ini_file(__DIR__ . '/../.env');

        $dsn = "mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_NAME']};charset=utf8mb4";

        $this->connection = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function query(string $sql, array $params = []): PDOStatement {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);

        return $statement;
    }

    public static function getInstance(): Database {
        return self::$instance ??= new Database();
    }

    public function lastInsertId(): string {
        return $this->connection->lastInsertId();
    }
}