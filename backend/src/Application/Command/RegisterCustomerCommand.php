<?php

declare(strict_types=1);

namespace App\Command;

final readonly class RegisterCustomerCommand
{
    public function __construct(
        public string $name,
        public string $email,
        public string $status,
    ) {}
}
