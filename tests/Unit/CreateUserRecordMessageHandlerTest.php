<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Client\IpLocation;
use App\Client\IpLocationClientInterface;
use App\Document\UserRecord;
use App\Factory\UserRecordFactory;
use App\Message\CreateUserRecordMessage;
use App\MessageHandler\CreateUserRecordMessageHandler;
use App\Repository\UserRecordRepositoryInterface;
use PHPUnit\Framework\TestCase;

final class CreateUserRecordMessageHandlerTest extends TestCase
{
    public function testLooksUpLocationAndPersistsRecord(): void
    {
        $client = $this->createMock(IpLocationClientInterface::class);
        $client->expects(self::once())
            ->method('lookup')
            ->with('8.8.8.8')
            ->willReturn(new IpLocation('US', 'United States'));

        $repository = $this->createMock(UserRecordRepositoryInterface::class);
        $repository->expects(self::once())
            ->method('save')
            ->with(self::callback(static fn (UserRecord $record): bool => $record->countryCode === 'US'));

        $handler = new CreateUserRecordMessageHandler($client, new UserRecordFactory(), $repository);
        $handler(new CreateUserRecordMessage('John', 'Doe', ['+380971234567'], '8.8.8.8'));
    }
}
