<?php

declare(strict_types=1);

namespace App\Controller;

use App\Request\CreateUserRecordRequest;
use App\Service\CreateUserRecordProducer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/user-records', name: 'api_user_records_create', methods: ['POST'])]
final class CreateUserRecordController extends AbstractController
{
    public function __construct(private readonly CreateUserRecordProducer $producer)
    {
    }

    public function __invoke(
        #[MapRequestPayload(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)]
        CreateUserRecordRequest $request,
    ): JsonResponse {
        $this->producer->produce($request);

        return new JsonResponse(null, Response::HTTP_ACCEPTED);
    }
}
