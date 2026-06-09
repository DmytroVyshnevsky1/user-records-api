<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Document\UserRecord;
use App\Repository\PaginatedResult;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class UserRecordRepositoryTest extends TestCase
{
    public function testPaginatedResultKeepsRepositoryResultMetadata(): void
    {
        $record = new UserRecord(
            '018f8b7c-8f1f-7000-9000-000000000001',
            'John',
            'Doe',
            ['+380971234567'],
            '8.8.8.8',
            null,
            null,
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );

        $result = new PaginatedResult([$record], 2, 10, 21);

        self::assertSame([$record], $result->items);
        self::assertSame(2, $result->page);
        self::assertSame(10, $result->limit);
        self::assertSame(21, $result->total);
    }
}
