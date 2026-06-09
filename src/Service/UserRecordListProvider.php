<?php

declare(strict_types=1);

namespace App\Service;

use App\Document\UserRecord;
use App\Query\UserRecordListQuery;
use App\Repository\PaginatedResult;
use App\Repository\UserRecordRepositoryInterface;

final readonly class UserRecordListProvider
{
    public function __construct(private UserRecordRepositoryInterface $repository)
    {
    }

    /**
     * @return PaginatedResult<UserRecord>
     */
    public function provide(UserRecordListQuery $query): PaginatedResult
    {
        return $this->repository->findPaginated(
            $query->page,
            $query->limit,
            $query->sort,
            $query->direction,
        );
    }
}
