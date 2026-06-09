<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Client\IpLocation;
use App\Client\IpLocationClientInterface;
use App\Factory\UserRecordFactory;
use App\Message\CreateUserRecordMessage;
use App\Repository\UserRecordRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateUserRecordMessageHandler
{
    public function __construct(
        private IpLocationClientInterface $ipLocationClient,
        private UserRecordFactory $factory,
        private UserRecordRepositoryInterface $repository,
    ) {
    }

    public function __invoke(CreateUserRecordMessage $message): void
    {
        $location = $message->ipAddress === null
            ? IpLocation::empty()
            : $this->ipLocationClient->lookup($message->ipAddress);

        $record = $this->factory->create($message, $location->countryCode, $location->countryName);

        $this->repository->save($record);
    }
}
