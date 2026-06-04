<?php

declare(strict_types=1);

namespace Domain\Entity;

final class FloorPlan
{
    private function __construct(
        public private(set) string $id,
        public private(set) string $buildingId,
        public private(set) string $name,
        public private(set) string $filePath,
        public private(set) \DateTimeImmutable $createdAt,
    ) {}

    public static function create(
        string $id,
        string $buildingId,
        string $name,
        string $filePath,
    ): self {
        return new self(
            id: $id,
            buildingId: $buildingId,
            name: $name,
            filePath: $filePath,
            createdAt: new \DateTimeImmutable(),
        );
    }
}
