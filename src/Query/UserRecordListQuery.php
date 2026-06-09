<?php

declare(strict_types=1);

namespace App\Query;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class UserRecordListQuery
{
    public const DEFAULT_PAGE = 1;
    public const DEFAULT_LIMIT = 20;
    public const MAX_LIMIT = 100;
    public const DEFAULT_SORT = 'createdAt';
    public const DEFAULT_DIRECTION = 'desc';
    public const ALLOWED_SORTS = ['createdAt', 'firstName', 'lastName'];
    public const ALLOWED_DIRECTIONS = ['asc', 'desc'];

    public function __construct(
        #[Assert\Positive]
        public int $page = self::DEFAULT_PAGE,
        #[Assert\Range(min: 1, max: self::MAX_LIMIT)]
        public int $limit = self::DEFAULT_LIMIT,
        #[Assert\Choice(choices: self::ALLOWED_SORTS)]
        public string $sort = self::DEFAULT_SORT,
        #[Assert\Choice(choices: self::ALLOWED_DIRECTIONS)]
        public string $direction = self::DEFAULT_DIRECTION,
    ) {
    }
}
