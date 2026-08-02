<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\IncidentDetected;
use Domain\Events\LowBatteryDetected;
use Illuminate\Contracts\Queue\ShouldQueue;

final class CheckBatteryLevel implements ShouldQueue
{
    public string $queue = 'monitoring';

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct() {}

    public function handle(IncidentDetected $event): void
    {
        // Battery is considered low if below 20%
        if ($event->batteryLevel < 20) {
            event(new LowBatteryDetected(
                sensorNodeId: $event->sensorNodeId,
                sensorNodeName: $event->sensorNodeName,
                gatewayId: $event->gatewayId,
                batteryLevel: $event->batteryLevel,
            ));
        }
    }
}
