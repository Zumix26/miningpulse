<?php

declare(strict_types=1);

namespace Domain\Entity;

final class RodentCatch
{
    private function __construct(
        public private(set) string $id,
        public private(set) string $trapId,
        public private(set) \DateTimeImmutable $caughtAt,
        public private(set) int $batteryLevel,
        public private(set) int $rssi,
        public private(set) ?\DateTimeImmutable $createdAt,
        public private(set) ?array $metadata = null,
    ) {}

    public static function create(
        string $id,
        string $trapId,
        \DateTimeImmutable $caughtAt,
        int $batteryLevel,
        int $rssi,
        ?\DateTimeImmutable $createdAt = null,
        ?array $metadata = null,
    ): self {
        return new self($id, $trapId, $caughtAt, $batteryLevel, $rssi, $createdAt, $metadata);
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
