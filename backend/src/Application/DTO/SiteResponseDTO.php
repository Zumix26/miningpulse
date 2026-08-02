<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class SiteResponseDTO
{
    public function __construct(
        public string $id,
        public string $customerId,
        public string $name,
        public string $createdAt,
    ) {}
}
