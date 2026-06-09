<?php

declare(strict_types=1);

namespace App\Client;

final readonly class IpLocation
{
    public function __construct(
        public ?string $countryCode,
        public ?string $countryName,
    ) {
    }

    public static function empty(): self
    {
        return new self(null, null);
    }
}
