<?php

declare(strict_types=1);

namespace App\Command;

use Domain\Enum\Type\IncidentType;

final readonly class RegisterIncidentEventCommand
{
    public function __construct(
        public string $sensorNodeId,
        public IncidentType $type,
        public int $timestamp,
        public int $batteryLevel,
        public int $rssi,
        public ?array $metadata = null,
    ) {}
}
