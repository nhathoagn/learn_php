<?php

declare(strict_types=1);

namespace Learn\Php;

class User
{
    public function hello(string $name): string
    {
        return "Hello, " . $name;
    }
}
