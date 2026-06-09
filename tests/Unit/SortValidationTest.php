<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Exception\BadRequestException;
use App\Query\UserRecordListQuery;
use PHPUnit\Framework\TestCase;

final class SortValidationTest extends TestCase
{
    public function testAllowsSupportedSortAndDirection(): void
    {
        $query = UserRecordListQuery::fromArray([
            'page' => '1',
            'limit' => '20',
            'sort' => 'lastName',
            'direction' => 'asc',
        ]);

        self::assertSame('lastName', $query->sort);
        self::assertSame('asc', $query->direction);
    }

    public function testRejectsInvalidSort(): void
    {
        $this->expectException(BadRequestException::class);

        UserRecordListQuery::fromArray(['sort' => 'email']);
    }

    public function testRejectsInvalidDirection(): void
    {
        $this->expectException(BadRequestException::class);

        UserRecordListQuery::fromArray(['direction' => 'sideways']);
    }
}
