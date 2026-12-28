<?php

declare(strict_types=1);

namespace Learn\Php;

use InvalidArgumentException;

class Product
{
    public function __construct(
        public string $name,
        public readonly int $price
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getDiscountPrice(float $discount): float
    {
        if ($discount < 0 || $discount > 100) {
            throw new InvalidArgumentException('Invalid discount');
        }

        return $this->price - ($this->price * $discount / 100);
    }
}
