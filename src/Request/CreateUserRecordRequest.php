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
        #[Assert\Length(max: 255)]
        public ?string $firstName = null,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public ?string $lastName = null,
        #[Assert\NotBlank]
        #[Assert\Count(min: 1)]
        #[Assert\All([
            new Assert\Type('string'),
            new Assert\Regex(pattern: '/^\+[1-9]\d{7,14}$/', message: 'This value is not a valid phone number.'),
        ])]
        public ?array $phoneNumbers = null,
    ) {
    }

    /**
     * @return list<string>
     */
    public function normalizedPhoneNumbers(): array
    {
        return array_values($this->phoneNumbers ?? []);
    }
}
