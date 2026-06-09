<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;

final readonly class ClientIpResolver
{
    public function resolve(Request $request): string
    {
        return $request->getClientIp() ?? '0.0.0.0';
    }
}
