<?php
declare(strict_types=1);


class Database
{
    private $pdo;
    public function __construct(string $host, string $username, string $password, string $database)
    {
        $dns = "mysql:host=$host;dbname=$database; charset=utf8mb4";

        $this->pdo = new PDO($dns, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    public function query(string $sql, array $parameters = [])
    {
        $stmt = $this->pdo->prepare($sql)->execute($parameters);
        return $stmt;
    }
}