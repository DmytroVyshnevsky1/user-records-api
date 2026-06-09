<?php

declare(strict_types=1);

namespace App\Client;

use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class IpLocateClient implements IpLocationClientInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $baseUrl,
        private float $timeout,
    ) {
    }

    public function lookup(string $ipAddress): IpLocation
    {
        try {
            $response = $this->httpClient->request('GET', rtrim($this->baseUrl, '/') . '/' . $ipAddress, [
                'timeout' => $this->timeout,
            ]);

            if ($response->getStatusCode() >= 400) {
                return IpLocation::empty();
            }

            $data = $response->toArray(false);

            return new IpLocation(
                is_string($data['country_code'] ?? null) ? $data['country_code'] : null,
                is_string($data['country'] ?? null) ? $data['country'] : null,
            );
        } catch (TransportExceptionInterface) {
            return IpLocation::empty();
        } catch (\Throwable) {
            return IpLocation::empty();
        }
    }
}
