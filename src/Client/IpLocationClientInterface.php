<?php

declare(strict_types=1);

namespace App\Client;

interface IpLocationClientInterface
{
    public function lookup(string $ipAddress): IpLocation;
}
