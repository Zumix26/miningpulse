<?php

declare(strict_types=1);

namespace App\Command;

final readonly class DeleteBranchCommand
{
    public function __construct(
        public string $branchId,
    ) {}
}
