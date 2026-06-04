<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Branch;

interface BranchRepositoryInterface
{
    public function save(Branch $branch): void;

    public function findById(string $id): ?Branch;

    public function delete(Branch $branch): void;

    public function nextIdentity(): string;
}
