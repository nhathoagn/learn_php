<?php

declare(strict_types=1);
namespace Learn\Php;
use PDO;
class Database {
    private PDO $connection;
    public function __construct()
    {
        $this->connection = new PDO(
              'sqlite:' . __DIR__ . '/../database/database.sqlite'
        );
        $this->connection->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
