<?php

declare(strict_types=1);

namespace App\Service;

use App\Message\CreateUserRecordMessage;
use App\Request\CreateUserRecordRequest;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class CreateUserRecordProducer
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private ClientIpResolver $clientIpResolver,
    ) {
    }

    public function produce(CreateUserRecordRequest $request): void
    {
        $this->messageBus->dispatch(new CreateUserRecordMessage(
            $request->firstName,
            $request->lastName,
            $request->phoneNumbers,
            $this->clientIpResolver->resolve(),
        ));
    }
}
