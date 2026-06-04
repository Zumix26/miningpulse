<?php

declare(strict_types=1);

namespace App\Command;

final readonly class RegisterPhotoTrapCommand
{
    public function __construct(
        public string $hardwareId,
    ) {}
}
