<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\CreateBranchCommand;
use Domain\Entity\Branch;
use Domain\Ports\BranchRepositoryInterface;

final readonly class CreateBranchHandler
{
    public function __construct(
        private BranchRepositoryInterface $branches,
    ) {}

    public function handle(CreateBranchCommand $command): Branch
    {
        $branch = Branch::create(
            id: $this->branches->nextIdentity(),
            customerId: $command->customerId,
            name: $command->name,
        );

        $this->branches->save($branch);

        return $branch;
    }
}
