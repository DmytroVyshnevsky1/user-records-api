<?php

declare(strict_types=1);

namespace App\Response;

use Symfony\Component\Validator\ConstraintViolationListInterface;

final readonly class ApiErrorResponse
{
    /**
     * @return array{code: int, message: string, errors: list<array{field: string, message: string}>}
     */
    public static function validation(ConstraintViolationListInterface $violations): array
    {
        $errors = [];
        foreach ($violations as $violation) {
            $errors[] = [
                'field' => $violation->getPropertyPath(),
                'message' => (string) $violation->getMessage(),
            ];
        }

        return [
            'code' => 400,
            'message' => 'Validation failed',
            'errors' => $errors,
        ];
    }

    /**
     * @param list<array{field: string, message: string}> $errors
     *
     * @return array{code: int, message: string, errors: list<array{field: string, message: string}>}
     */
    public static function badRequest(array $errors): array
    {
        return [
            'code' => 400,
            'message' => 'Bad request',
            'errors' => $errors,
        ];
    }
}
