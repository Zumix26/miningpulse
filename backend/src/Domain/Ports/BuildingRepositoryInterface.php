<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Building;

interface BuildingRepositoryInterface
{
    public function save(Building $building): void;

    public function findById(string $id): ?Building;

    public function delete(Building $building): void;

    public function nextIdentity(): string;
}
