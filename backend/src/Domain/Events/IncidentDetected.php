<?php

declare(strict_types=1);

namespace Domain\Events;

use Domain\Entity\IncidentEvent;
use Domain\Enum\Type\IncidentType;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class IncidentDetected implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public string $sensorNodeId,
        public string $incidentEventId,
        public string $sensorNodeName,
        public string $gatewayId,
        public IncidentType $incidentType,
        public int $batteryLevel,
        public int $totalIncidents,
        public string $detectedAt,
        public ?IncidentEvent $incidentEvent = null,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('farm-events');
    }

    public function broadcastAs(): string
    {
        return 'incident.detected';
    }

    public function broadcastWith(): array
    {
        $eventData = [
            'id' => $this->incidentEventId,
            'sensor_node_id' => $this->sensorNodeId,
            'type' => $this->incidentType->value,
            'detected_at' => $this->detectedAt,
            'battery_level' => $this->batteryLevel,
        ];

        if ($this->incidentEvent !== null) {
            $eventData['rssi'] = $this->incidentEvent->rssi;
            $eventData['signal_quality'] = $this->incidentEvent->signalQuality();
            $eventData['has_weak_signal'] = $this->incidentEvent->hasWeakSignal();
            $eventData['confirmation_status'] = $this->incidentEvent->confirmationStatus->value;
            $eventData['metadata'] = $this->incidentEvent->metadata;
        }

        $eventData['sensor_node'] = [
            'name' => $this->sensorNodeName,
            'id' => $this->sensorNodeId,
        ];

        return [
            'type' => 'incident_detected',
            'event' => $eventData,
        ];
    }
}
