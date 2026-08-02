<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\IncidentEvent;

interface IncidentEventRepositoryInterface
{
    public function save(IncidentEvent $incident): void;

    public function findById(string $id): ?IncidentEvent;

    /** @return IncidentEvent[] */
    public function findBySensorNodeId(string $sensorNodeId): array;

    public function nextIdentity(): string;
}
