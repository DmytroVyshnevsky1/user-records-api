<?php

declare(strict_types=1);

namespace App\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateUserRecordRequest
{
    /**
     * @param list<string> $phoneNumbers
     */
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Type('string')]
        #[Assert\Length(max: 255)]
        public mixed $firstName,
        #[Assert\NotBlank]
        #[Assert\Type('string')]
        #[Assert\Length(max: 255)]
        public mixed $lastName,
        #[Assert\NotBlank]
        #[Assert\Type('array')]
        #[Assert\Count(min: 1)]
        #[Assert\All([
            new Assert\Type('string'),
            new Assert\Regex(pattern: '/^\+[1-9]\d{7,14}$/', message: 'This value is not a valid phone number.'),
        ])]
        public mixed $phoneNumbers,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            $payload['firstName'] ?? null,
            $payload['lastName'] ?? null,
            $payload['phoneNumbers'] ?? null,
        );
    }

    /**
     * @return list<string>
     */
    public function normalizedPhoneNumbers(): array
    {
        return array_values($this->phoneNumbers);
    }
}
