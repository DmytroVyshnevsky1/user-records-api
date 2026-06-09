<?php

declare(strict_types=1);

namespace App\Validator;

final readonly class PhoneNumber
{
    public static function isValid(string $value): bool
    {
        return (bool) preg_match('/^\+[1-9]\d{7,14}$/', $value);
    }
}
