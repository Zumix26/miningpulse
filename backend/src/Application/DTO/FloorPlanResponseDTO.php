<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class FloorPlanResponseDTO
{
    public function __construct(
        public string $id,
        public string $buildingId,
        public string $name,
        public string $filePath,
        public \DateTimeImmutable $createdAt,
    ) {}
}
