<?php

declare(strict_types=1);

namespace App\Response;

use App\Document\UserRecord;

final readonly class UserRecordResponse
{
    /**
     * @return array{
     *     id: string,
     *     firstName: string,
     *     lastName: string,
     *     phoneNumbers: list<string>,
     *     ipAddress: string|null,
     *     countryCode: string|null,
     *     countryName: string|null,
     *     createdAt: string,
     *     updatedAt: string
     * }
     */
    public static function fromDocument(UserRecord $record): array
    {
        return [
            'id' => $record->id,
            'firstName' => $record->firstName,
            'lastName' => $record->lastName,
            'phoneNumbers' => $record->phoneNumbers,
            'ipAddress' => $record->ipAddress,
            'countryCode' => $record->countryCode,
            'countryName' => $record->countryName,
            'createdAt' => $record->createdAt->format(DATE_ATOM),
            'updatedAt' => $record->updatedAt->format(DATE_ATOM),
        ];
    }
}
