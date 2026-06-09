<?php

declare(strict_types=1);

namespace App\Factory;

use App\Document\UserRecord;
use App\Message\CreateUserRecordMessage;
use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

final readonly class UserRecordFactory
{
    public function create(CreateUserRecordMessage $message, ?string $countryCode, ?string $countryName): UserRecord
    {
        $now = new DateTimeImmutable();

        return new UserRecord(
            Uuid::v7()->toRfc4122(),
            $message->firstName,
            $message->lastName,
            $message->phoneNumbers,
            $message->ipAddress,
            $countryCode,
            $countryName,
            $now,
            $now,
        );
    }
}
