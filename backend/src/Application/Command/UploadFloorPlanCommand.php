<?php

declare(strict_types=1);

namespace App\Command;

final readonly class UploadFloorPlanCommand
{
    public function __construct(
        public string $buildingId,
        public string $name,
        public string $filePath,
    ) {}
}
