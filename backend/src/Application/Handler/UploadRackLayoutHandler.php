<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\UploadRackLayoutCommand;
use Domain\Entity\RackLayout;
use Domain\Ports\RackLayoutRepositoryInterface;

final readonly class UploadRackLayoutHandler
{
    public function __construct(
        private RackLayoutRepositoryInterface $repository,
    ) {}

    public function handle(UploadRackLayoutCommand $command): RackLayout
    {
        $rackLayout = RackLayout::create(
            id: $this->repository->nextIdentity(),
            facilityId: $command->facilityId,
            name: $command->name,
            filePath: $command->filePath,
        );

        $this->repository->save($rackLayout);

        return $rackLayout;
    }
}
