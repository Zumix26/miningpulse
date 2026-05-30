<?php

declare(strict_types=1);

namespace App\Command;

final readonly class RegisterMouseTrapCommand
{
    public function __construct(
        public string $hardwareId,
        public string $connectionType,
        public ?string $gatewayId = null,
    ) {}
}
