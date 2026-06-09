<?php

declare(strict_types=1);

namespace App\Response;

final readonly class PaginationResponse
{
    public function __construct(
        public int $page,
        public int $limit,
        public int $total,
    ) {
    }

    /**
     * @return array{page: int, limit: int, total: int}
     */
    public function toArray(): array
    {
        return [
            'page' => $this->page,
            'limit' => $this->limit,
            'total' => $this->total,
        ];
    }
}
