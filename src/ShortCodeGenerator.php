<?php
declare(strict_types=1);
namespace Learn\Php;

use InvalidArgumentException;

final class ShortCodeGenerator
{
    private const string ALPHABET =
    '23456789abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ';
    
    public function generate(int $length = 6): string
    {
        if ($length < 1 || $length > 32){
            throw new InvalidArgumentException('Độ dài mã phải từ 1 đến 32 ký');
        }
        
        $maxIndex = strlen(self::ALPHABET) - 1;
        $code = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomIndex = random_int(0,$maxIndex);
            $code .= self::ALPHABET[$randomIndex];
        }
        return $code;
    }
}