<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\IncidentConfirmationStatus;
use Domain\Enum\Type\IncidentType;

final class IncidentEvent
{
    private function __construct(
        public private(set) string $id,
        public private(set) string $sensorNodeId,
        public private(set) IncidentType $type,
        public private(set) \DateTimeImmutable $detectedAt,
        public private(set) int $batteryLevel,
        public private(set) int $rssi,
        public private(set) IncidentConfirmationStatus $confirmationStatus,
        public private(set) ?string $visionCaptureId = null,
        public private(set) ?\DateTimeImmutable $createdAt = null,
        public private(set) ?array $metadata = null,
    ) {}

    public static function create(
        string $id,
        string $sensorNodeId,
        IncidentType $type,
        \DateTimeImmutable $detectedAt,
        int $batteryLevel,
        int $rssi,
        ?\DateTimeImmutable $createdAt = null,
        ?array $metadata = null,
    ): self {
        return new self(
            id: $id,
            sensorNodeId: $sensorNodeId,
            type: $type,
            detectedAt: $detectedAt,
            batteryLevel: $batteryLevel,
            rssi: $rssi,
            confirmationStatus: IncidentConfirmationStatus::PENDING,
            createdAt: $createdAt,
            metadata: $metadata,
        );
    }

    public function confirm(string $visionCaptureId): void
    {
        $this->confirmationStatus = IncidentConfirmationStatus::CONFIRMED;
        $this->visionCaptureId = $visionCaptureId;
    }

    public function markFalsePositive(?string $visionCaptureId = null): void
    {
        $this->confirmationStatus = IncidentConfirmationStatus::FALSE_POSITIVE;
        if ($visionCaptureId !== null) {
            $this->visionCaptureId = $visionCaptureId;
        }
    }

    public function resolve(): void
    {
        $this->confirmationStatus = IncidentConfirmationStatus::RESOLVED;
    }

    public function signalQuality(): string
    {
        return match (true) {
            $this->rssi > -50 => 'excellent',
            $this->rssi > -60 => 'good',
            $this->rssi > -70 => 'fair',
            $this->rssi > -80 => 'poor',
            default => 'very_poor',
        };
    }

    public function hasWeakSignal(): bool
    {
        return $this->rssi <= -70;
    }
}
