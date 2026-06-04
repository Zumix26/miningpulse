<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\FloorPlan;

interface FloorPlanRepositoryInterface
{
    public function save(FloorPlan $floorPlan): void;

    public function findById(string $id): ?FloorPlan;

    public function delete(FloorPlan $floorPlan): void;

    public function nextIdentity(): string;
}
