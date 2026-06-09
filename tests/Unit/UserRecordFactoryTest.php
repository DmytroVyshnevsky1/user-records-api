<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Factory\UserRecordFactory;
use App\Message\CreateUserRecordMessage;
use PHPUnit\Framework\TestCase;

final class UserRecordFactoryTest extends TestCase
{
    public function testCreatesUserRecordDocument(): void
    {
        $record = (new UserRecordFactory())->create(
            new CreateUserRecordMessage('John', 'Doe', ['+380971234567'], '8.8.8.8'),
            'US',
            'United States',
        );

        self::assertSame('John', $record->firstName);
        self::assertSame('Doe', $record->lastName);
        self::assertSame(['+380971234567'], $record->phoneNumbers);
        self::assertSame('8.8.8.8', $record->ipAddress);
        self::assertSame('US', $record->countryCode);
        self::assertSame('United States', $record->countryName);
        self::assertNotEmpty($record->id);
    }
}
