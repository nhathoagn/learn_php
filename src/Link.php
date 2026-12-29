<?php

declare(strict_types=1);

namespace Learn\Php;

use DateTimeImmutable;
use DateTimeZone;

final readonly class Link 
{
    public function __construct(
        public int $id,
        public string $code,
        public string $originalUrl,
        public ?string $expiresAt,
        public bool $isActive,
        public string $createdAt,
        public string $updatedAt,
    )
    {}
    
    public function isExpired(): bool
    {
        if ($this -> expiresAt === null) {
            return false;
        }
        
       $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
       $expiresAt = new DateTimeImmutable($this->expiresAt);
       
       return $expiresAt <= $now;
    }
    
    /**
         * @return array{
         *     id: int,
         *     code: string,
         *     original_url: string,
         *     expires_at: ?string,
         *     is_active: bool,
         *     created_at: string,
         *     updated_at: string
         * }
         */
        public function toArray(): array
        {
            return [
                'id' => $this->id,
                'code' => $this->code,
                'original_url' => $this->originalUrl,
                'expires_at' => $this->expiresAt,
                'is_active' => $this->isActive,
                'created_at' => $this->createdAt,
                'updated_at' => $this->updatedAt,
            ];
        }
}