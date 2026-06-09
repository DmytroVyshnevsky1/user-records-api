<?php

declare(strict_types=1);

namespace App\Query;

use App\Exception\BadRequestException;

final readonly class UserRecordListQuery
{
    public const DEFAULT_PAGE = 1;
    public const DEFAULT_LIMIT = 20;
    public const MAX_LIMIT = 100;
    public const DEFAULT_SORT = 'createdAt';
    public const DEFAULT_DIRECTION = 'desc';
    public const ALLOWED_SORTS = ['createdAt', 'firstName', 'lastName'];
    public const ALLOWED_DIRECTIONS = ['asc', 'desc'];

    private function __construct(
        public int $page,
        public int $limit,
        public string $sort,
        public string $direction,
    ) {
    }

    /**
     * @param array<string, mixed> $query
     */
    public static function fromArray(array $query): self
    {
        $page = self::positiveInt($query['page'] ?? self::DEFAULT_PAGE, 'page');
        $limit = self::positiveInt($query['limit'] ?? self::DEFAULT_LIMIT, 'limit');

        if ($limit > self::MAX_LIMIT) {
            throw BadRequestException::withError('limit', 'Limit must not be greater than 100.');
        }

        $sort = (string) ($query['sort'] ?? self::DEFAULT_SORT);
        if (!in_array($sort, self::ALLOWED_SORTS, true)) {
            throw BadRequestException::withError('sort', 'Invalid sort field.');
        }

        $direction = strtolower((string) ($query['direction'] ?? self::DEFAULT_DIRECTION));
        if (!in_array($direction, self::ALLOWED_DIRECTIONS, true)) {
            throw BadRequestException::withError('direction', 'Invalid sort direction.');
        }

        return new self($page, $limit, $sort, $direction);
    }

    private static function positiveInt(mixed $value, string $field): int
    {
        if (!is_numeric($value) || (int) $value < 1) {
            throw BadRequestException::withError($field, ucfirst($field) . ' must be a positive integer.');
        }

        return (int) $value;
    }
}
