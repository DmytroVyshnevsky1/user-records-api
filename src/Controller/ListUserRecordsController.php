<?php

declare(strict_types=1);

namespace App\Controller;

use App\Query\UserRecordListQuery;
use App\Repository\UserRecordRepositoryInterface;
use App\Response\PaginationResponse;
use App\Response\UserRecordResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/user-records', name: 'api_user_records_list', methods: ['GET'])]
final class ListUserRecordsController extends AbstractController
{
    public function __construct(private readonly UserRecordRepositoryInterface $repository)
    {
    }

    public function __invoke(
        #[MapQueryString(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)]
        UserRecordListQuery $query = new UserRecordListQuery(),
    ): JsonResponse {
        $result = $this->repository->findPaginated(
            $query->page,
            $query->limit,
            $query->sort,
            $query->direction,
        );

        return new JsonResponse([
            'items' => array_map(
                static fn ($record): array => UserRecordResponse::fromDocument($record),
                $result->items,
            ),
            'pagination' => (new PaginationResponse($result->page, $result->limit, $result->total))->toArray(),
        ]);
    }
}
