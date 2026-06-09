<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

final class BadRequestException extends RuntimeException
{
    /**
     * @param list<array{field: string, message: string}> $errors
     */
    public function __construct(private readonly array $errors)
    {
        parent::__construct('Bad request', 400);
    }

    public static function withError(string $field, string $message): self
    {
        return new self([['field' => $field, 'message' => $message]]);
    }

    /**
     * @return list<array{field: string, message: string}>
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
