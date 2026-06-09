<?php

declare(strict_types=1);

namespace App\Controller;

use App\Exception\BadRequestException;
use App\Message\CreateUserRecordMessage;
use App\Query\UserRecordListQuery;
use App\Repository\UserRecordRepositoryInterface;
use App\Request\CreateUserRecordRequest;
use App\Response\ApiErrorResponse;
use App\Response\PaginationResponse;
use App\Response\UserRecordResponse;
use App\Service\ClientIpResolver;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/user-records')]
final class UserRecordController extends AbstractController
{
    public function __construct(
        private readonly MessageBusInterface $messageBus,
        private readonly ValidatorInterface $validator,
        private readonly ClientIpResolver $clientIpResolver,
        private readonly UserRecordRepositoryInterface $repository,
    ) {
    }

    #[Route('', name: 'api_user_records_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            throw BadRequestException::withError('body', 'Request body must be valid JSON object.');
        }

        $createRequest = CreateUserRecordRequest::fromArray($payload);
        $violations = $this->validator->validate($createRequest);
        if ($violations->count() > 0) {
            return new JsonResponse(ApiErrorResponse::validation($violations), Response::HTTP_BAD_REQUEST);
        }

        $this->messageBus->dispatch(new CreateUserRecordMessage(
            (string) $createRequest->firstName,
            (string) $createRequest->lastName,
            $createRequest->normalizedPhoneNumbers(),
            $this->clientIpResolver->resolve($request),
        ));

        return new JsonResponse(null, Response::HTTP_ACCEPTED);
    }

    #[Route('', name: 'api_user_records_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $query = UserRecordListQuery::fromArray($request->query->all());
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
