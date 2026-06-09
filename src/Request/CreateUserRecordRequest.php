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
        public string $firstName,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $lastName,
        #[Assert\NotBlank]
        #[Assert\Count(min: 1)]
        #[Assert\All([
            new Assert\Type('string'),
            new Assert\Regex(pattern: '/^\+[1-9]\d{7,14}$/', message: 'This value is not a valid phone number.'),
        ])]
        public array $phoneNumbers,
    ) {
    }
}
