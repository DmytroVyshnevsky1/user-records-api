<?php

declare(strict_types=1);

namespace App\Document;

use DateTimeImmutable;
use Doctrine\ODM\MongoDB\Mapping\Annotations as MongoDB;

#[MongoDB\Document(collection: 'user_records')]
#[MongoDB\Index(keys: ['createdAt' => 'desc'])]
#[MongoDB\Index(keys: ['firstName' => 'asc'])]
#[MongoDB\Index(keys: ['lastName' => 'asc'])]
class UserRecord
{
    /**
     * @param list<string> $phoneNumbers
     */
    public function __construct(
        #[MongoDB\Id(strategy: 'NONE', type: 'string')]
        public string $id,
        #[MongoDB\Field(type: 'string')]
        public string $firstName,
        #[MongoDB\Field(type: 'string')]
        public string $lastName,
        #[MongoDB\Field(type: 'collection')]
        public array $phoneNumbers,
        #[MongoDB\Field(type: 'string', nullable: true)]
        public ?string $ipAddress,
        #[MongoDB\Field(type: 'string', nullable: true)]
        public ?string $countryCode,
        #[MongoDB\Field(type: 'string', nullable: true)]
        public ?string $countryName,
        #[MongoDB\Field(type: 'date_immutable')]
        public DateTimeImmutable $createdAt,
        #[MongoDB\Field(type: 'date_immutable')]
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
