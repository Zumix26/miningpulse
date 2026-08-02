<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Facility;

interface FacilityRepositoryInterface
{
    public function save(Facility $facility): void;

    public function findById(string $id): ?Facility;

    public function delete(Facility $facility): void;

    public function nextIdentity(): string;
}
