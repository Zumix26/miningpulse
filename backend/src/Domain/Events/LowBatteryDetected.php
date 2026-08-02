<?php

declare(strict_types=1);

namespace Domain\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class LowBatteryDetected
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public string $sensorNodeId,
        public string $sensorNodeName,
        public string $gatewayId,
        public int $batteryLevel,
    ) {}
}
