<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\UploadFloorPlanCommand;
use Domain\Entity\FloorPlan;
use Domain\Ports\FloorPlanRepositoryInterface;

final readonly class UploadFloorPlanHandler
{
    public function __construct(
        private FloorPlanRepositoryInterface $repository,
    ) {}

    public function handle(UploadFloorPlanCommand $command): FloorPlan
    {
        $floorPlan = FloorPlan::create(
            id: $this->repository->nextIdentity(),
            buildingId: $command->buildingId,
            name: $command->name,
            filePath: $command->filePath,
        );

        $this->repository->save($floorPlan);

        return $floorPlan;
    }
}
