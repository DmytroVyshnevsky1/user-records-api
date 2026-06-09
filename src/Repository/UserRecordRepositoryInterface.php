<?php

declare(strict_types=1);

namespace App\Repository;

use App\Document\UserRecord;

interface UserRecordRepositoryInterface
{
    public function save(UserRecord $record): void;

    /**
     * @return PaginatedResult<UserRecord>
     */
    public function findPaginated(int $page, int $limit, string $sort, string $direction): PaginatedResult;
}
