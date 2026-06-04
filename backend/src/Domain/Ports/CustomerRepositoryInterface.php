<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Customer;

interface CustomerRepositoryInterface
{
    public function save(Customer $customer): void;

    public function findById(string $id): ?Customer;

    public function findByEmail(string $email): ?Customer;

    public function nextIdentity(): string;
}
