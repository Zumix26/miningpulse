<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\RodentCatch;

interface RodentCatchRepositoryInterface
{
    public function save(RodentCatch $catch): void;

    public function findById(string $id): ?RodentCatch;

    /** @return RodentCatch[] */
    public function findByTrapId(string $trapId): array;

    public function nextIdentity(): string;
}
