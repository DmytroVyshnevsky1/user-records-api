<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Client\IpLocateClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class IpLocateClientTest extends TestCase
{
    public function testReturnsCountryInformation(): void
    {
        $client = new IpLocateClient(
            new MockHttpClient(new MockResponse('{"country_code":"US","country":"United States"}')),
            'https://example.test/lookup',
            1.0,
        );

        $location = $client->lookup('8.8.8.8');

        self::assertSame('US', $location->countryCode);
        self::assertSame('United States', $location->countryName);
    }

    public function testReturnsNullLocationOnFailure(): void
    {
        $client = new IpLocateClient(
            new MockHttpClient(new MockResponse('', ['http_code' => 500])),
            'https://example.test/lookup',
            1.0,
        );

        $location = $client->lookup('8.8.8.8');

        self::assertNull($location->countryCode);
        self::assertNull($location->countryName);
    }
}
