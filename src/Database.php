<?php

    declare(strict_types=1);

    namespace Learn\Php;

    use PDO;
    use RuntimeException;

    final class Database
    {
        private PDO $connection;

        public function __construct(
            string $dbPath = __DIR__ . '/../database/database.sqlite',
        ) {
            $this->connection = new PDO(
                dsn: 'sqlite:' . $dbPath,
                options: [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ],
            );

            $this->connection->exec('PRAGMA foreign_keys = ON;');
        }

        public function getConnection(): PDO
        {
            return $this->connection;
        }

        public function initSchema(): void
        {
            $sql = file_get_contents(__DIR__ . '/../database/schema.sql');

            if ($sql === false) {
                throw new RuntimeException('Không thể đọc file database/schema.sql');
            }

            $this->connection->exec($sql);
        }
    }