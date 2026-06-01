<?php

declare(strict_types=1);

namespace App\Command;

final class RegisterBaitStationCommand
{
    public function __construct(
        public string $hardwareId,
        public float $maxWeight,
        public string $connectionType,
        public ?string $gatewayId = null,
    ) {}
}
