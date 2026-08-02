<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterIncidentEventCommand;
use Domain\Entity\IncidentEvent;
use Domain\Entity\RackSensorNode;
use Domain\Events\IncidentDetected;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\IncidentEventRepositoryInterface;

final readonly class RegisterIncidentEventHandler
{
    public function __construct(
        private DeviceRepositoryInterface $deviceRepository,
        private IncidentEventRepositoryInterface $incidentRepository,
    ) {}

    public function handle(RegisterIncidentEventCommand $command): IncidentEvent
    {
        $device = $this->deviceRepository->findById($command->sensorNodeId);

        if (! $device instanceof RackSensorNode) {
            throw new \DomainException("RackSensorNode '{$command->sensorNodeId}' not found.");
        }

        $detectedAt = new \DateTimeImmutable()->setTimestamp($command->timestamp);

        $incident = IncidentEvent::create(
            id: $this->incidentRepository->nextIdentity(),
            sensorNodeId: $command->sensorNodeId,
            type: $command->type,
            detectedAt: $detectedAt,
            batteryLevel: $command->batteryLevel,
            rssi: $command->rssi,
            createdAt: new \DateTimeImmutable(),
            metadata: $command->metadata,
        );

        $this->incidentRepository->save($incident);

        event(new IncidentDetected(
            sensorNodeId: $device->id,
            incidentEventId: $incident->id,
            sensorNodeName: $device->hardwareId->value,
            gatewayId: '',
            incidentType: $incident->type,
            batteryLevel: $command->batteryLevel,
            totalIncidents: 0,
            detectedAt: $detectedAt->format(\DateTimeInterface::ATOM),
            incidentEvent: $incident,
        ));

        return $incident;
    }
}
