<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\Query\UserRecordListQuery;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

final class SortValidationTest extends TestCase
{
    public function testAllowsSupportedSortAndDirection(): void
    {
        $query = new UserRecordListQuery(sort: 'lastName', direction: 'asc');
        $violations = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator()
            ->validate($query);

        self::assertSame('lastName', $query->sort);
        self::assertSame('asc', $query->direction);
        self::assertCount(0, $violations);
    }

    public function testRejectsInvalidSort(): void
    {
        $violations = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator()
            ->validate(new UserRecordListQuery(sort: 'email'));

        self::assertGreaterThan(0, $violations->count());
    }

    public function testRejectsInvalidDirection(): void
    {
        $violations = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator()
            ->validate(new UserRecordListQuery(direction: 'sideways'));

        self::assertGreaterThan(0, $violations->count());
    }
}
