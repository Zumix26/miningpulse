<?php

declare(strict_types=1);

namespace App\Command;

final readonly class PlaceDeviceCommand
{
    public function __construct(
        public string $deviceId,
        public ?string $rackLayoutId,
        public ?float $xCoord,
        public ?float $yCoord,
    ) {}
}
