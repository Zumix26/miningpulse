<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class RackLayoutResponseDTO
{
    public function __construct(
        public string $id,
        public string $facilityId,
        public string $name,
        public string $filePath,
        public \DateTimeImmutable $createdAt,
    ) {}
}
