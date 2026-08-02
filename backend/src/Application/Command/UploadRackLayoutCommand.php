<?php

declare(strict_types=1);

namespace App\Command;

final readonly class UploadRackLayoutCommand
{
    public function __construct(
        public string $facilityId,
        public string $name,
        public string $filePath,
    ) {}
}
