<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\DeleteBranchCommand;
use Domain\Ports\BranchRepositoryInterface;

final readonly class DeleteBranchHandler
{
    public function __construct(
        private BranchRepositoryInterface $branches,
    ) {}

    public function handle(DeleteBranchCommand $command): void
    {
        $branch = $this->branches->findById($command->branchId);

        if ($branch === null) {
            throw new \DomainException("Branch '{$command->branchId}' not found.");
        }

        $this->branches->delete($branch);
    }
}
