<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\CreateSiteCommand;
use Domain\Entity\Site;
use Domain\Ports\SiteRepositoryInterface;

final readonly class CreateSiteHandler
{
    public function __construct(
        private SiteRepositoryInterface $sites,
    ) {}

    public function handle(CreateSiteCommand $command): Site
    {
        $site = Site::create(
            id: $this->sites->nextIdentity(),
            customerId: $command->customerId,
            name: $command->name,
        );

        $this->sites->save($site);

        return $site;
    }
}
