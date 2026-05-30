<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\RegisterCustomerCommand;
use Domain\Entity\Customer;
use Domain\Enum\Status\CustomerStatus;
use Domain\Ports\CustomerRepositoryInterface;

final readonly class RegisterCustomerHandler
{
    public function __construct(
        private CustomerRepositoryInterface $repository,
    ) {}

    public function handle(RegisterCustomerCommand $command): Customer
    {
        if ($this->repository->findByEmail($command->email) !== null) {
            throw new \DomainException("Customer with email '{$command->email}' already exists.");
        }

        $customer = new Customer(
            id: $this->repository->nextIdentity(),
            name: $command->name,
            email: $command->email,
            status: CustomerStatus::from($command->status),
        );

        $this->repository->save($customer);

        return $customer;
    }
}
