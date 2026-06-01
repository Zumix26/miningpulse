<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\TrapSnapshot;

interface TrapSnapshotRepositoryInterface
{
    public function save(TrapSnapshot $snapshot): void;

    public function findById(string $id): ?TrapSnapshot;

    public function nextIdentity(): string;
}
