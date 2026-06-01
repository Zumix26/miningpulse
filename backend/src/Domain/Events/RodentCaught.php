<?php

declare(strict_types=1);

namespace Domain\Events;

use Domain\Entity\RodentCatch;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class RodentCaught implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public string $trapId,
        public string $rodentCatchId,
        public string $trapName,
        public string $gatewayId,
        public int $batteryLevel,
        public int $totalCatches,
        public string $caughtAt,
        public ?RodentCatch $rodentCatch = null,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('trap-events');
    }

    public function broadcastAs(): string
    {
        return 'rodent.caught';
    }

    public function broadcastWith(): array
    {
        $eventData = [
            'id' => $this->rodentCatchId,
            'trap_id' => $this->trapId,
            'caught_at' => $this->caughtAt,
            'battery_level' => $this->batteryLevel,
        ];

        if ($this->rodentCatch !== null) {
            $eventData['rssi'] = $this->rodentCatch->rssi;
            $eventData['signal_quality'] = $this->rodentCatch->signalQuality();
            $eventData['has_weak_signal'] = $this->rodentCatch->hasWeakSignal();
            $eventData['metadata'] = $this->rodentCatch->metadata;
        }

        $eventData['trap'] = [
            'name' => $this->trapName,
            'id' => $this->trapId,
        ];

        return [
            'type' => 'rodent_caught',
            'event' => $eventData,
        ];
    }
}
