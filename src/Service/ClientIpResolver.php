<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

final readonly class ClientIpResolver
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    public function resolve(): ?string
    {
        return $this->requestStack->getCurrentRequest()?->getClientIp();
    }
}
