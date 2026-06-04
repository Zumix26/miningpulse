<?php

declare(strict_types=1);

namespace App\Command;

final readonly class CreateBranchCommand
{
    public function __construct(
        public string $customerId,
        public string $name,
    ) {}
}
