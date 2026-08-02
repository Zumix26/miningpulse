<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\RackLayout;

interface RackLayoutRepositoryInterface
{
    public function save(RackLayout $rackLayout): void;

    public function findById(string $id): ?RackLayout;

    public function delete(RackLayout $rackLayout): void;

    public function nextIdentity(): string;
}
