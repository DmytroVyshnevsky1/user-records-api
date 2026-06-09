<?php

declare(strict_types=1);

namespace App\Repository;

use App\Document\UserRecord;
use Doctrine\ODM\MongoDB\DocumentManager;

final readonly class MongoUserRecordRepository implements UserRecordRepositoryInterface
{
    public function __construct(private DocumentManager $documentManager)
    {
    }

    public function save(UserRecord $record): void
    {
        $this->documentManager->persist($record);
        $this->documentManager->flush();
    }

    public function findPaginated(int $page, int $limit, string $sort, string $direction): PaginatedResult
    {
        $offset = ($page - 1) * $limit;
        $sortDirection = $direction === 'asc' ? 'asc' : 'desc';

        $repository = $this->documentManager->getRepository(UserRecord::class);
        $queryBuilder = $repository->createQueryBuilder()
            ->sort($sort, $sortDirection)
            ->skip($offset)
            ->limit($limit);

        $items = array_values(iterator_to_array($queryBuilder->getQuery()->execute()));
        $total = $repository->createQueryBuilder()->count()->getQuery()->execute();

        return new PaginatedResult($items, $page, $limit, (int) $total);
    }
}
