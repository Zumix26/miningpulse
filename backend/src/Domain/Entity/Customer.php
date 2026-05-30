<?php

declare(strict_types=1);

namespace Domain\Entity;

use Domain\Enum\Status\CustomerStatus;

class Customer
{
    public function __construct(
        public private(set) string $id,
        public private(set) string $name,
        public private(set) string $email,
        public private(set) CustomerStatus $status,
    ) {}
}
