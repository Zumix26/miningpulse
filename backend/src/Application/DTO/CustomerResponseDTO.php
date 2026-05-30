<?php

declare(strict_types=1);

namespace App\DTO;

use Domain\Entity\Customer;
use Domain\Enum\Status\CustomerStatus;

final readonly class CustomerResponseDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public CustomerStatus $status,
    ) {}

    public static function fromDomain(Customer $customer): self
    {
        return new self(
            id: $customer->id,
            name: $customer->name,
            email: $customer->email,
            status: $customer->status,
        );
    }
}
