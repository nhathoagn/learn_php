<?php

    declare(strict_types=1);

    namespace Learn\Php;

    use DateTimeImmutable;
    use DateTimeInterface;
    use DateTimeZone;
    use PDO;

    final class LinkRepository
    {
        public function __construct(
            private readonly PDO $pdo,
        ) {}

        public function create(string $code, string $originalUrl, ?string
        $expiresAt = null): Link
        {
            $now = (new DateTimeImmutable('now', new DateTimeZone('UTC')))
                ->format(DateTimeInterface::ATOM);

            $stmt = $this->pdo->prepare(
                'INSERT INTO links (code, original_url, expires_at,
                is_active, created_at, updated_at)
                 VALUES (:code, :original_url, :expires_at, :is_active,
                 :created_at, :updated_at)'
            );

            $stmt->execute([
                ':code' => $code,
                ':original_url' => $originalUrl,
                ':expires_at' => $expiresAt,
                ':is_active' => 1,
                ':created_at' => $now,
                ':updated_at' => $now,
            ]);

            $id = (int) $this->pdo->lastInsertId();

            return new Link(
                id: $id,
                code: $code,
                originalUrl: $originalUrl,
                expiresAt: $expiresAt,
                isActive: true,
                createdAt: $now,
                updatedAt: $now,
            );
        }

        public function findByCode(string $code): ?Link
        {
            $stmt = $this->pdo->prepare(
                'SELECT id, code, original_url, expires_at, is_active,
                created_at, updated_at
                 FROM links
                 WHERE code = :code
                 LIMIT 1'
            );

            $stmt->execute([':code' => $code]);
            $row = $stmt->fetch();

            if (!is_array($row)) {
                return null;
            }

            return new Link(
                id: (int) $row['id'],
                code: (string) $row['code'],
                originalUrl: (string) $row['original_url'],
                expiresAt: $row['expires_at'] !== null ? (string)
                $row['expires_at'] : null,
                isActive: (int) $row['is_active'] === 1,
                createdAt: (string) $row['created_at'],
                updatedAt: (string) $row['updated_at'],
            );
        }
    }