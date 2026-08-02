<?php

declare(strict_types=1);

namespace App\Command;

final readonly class RegisterVisionNodeCommand
{
    public function __construct(
        public string $hardwareId,
    ) {}
}
