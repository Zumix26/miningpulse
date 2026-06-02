<?php

declare(strict_types=1);

namespace App\Command;

final readonly class RegisterRodentCatchCommand
{
    public function __construct(
        public string $trapId,
        public int $timestamp,
        public int $batteryLevel,
        public int $rssi,
        public ?array $metadata = null,
    ) {}
}
