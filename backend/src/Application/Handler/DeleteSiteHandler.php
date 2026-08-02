<?php

declare(strict_types=1);

namespace App\Handler;

use App\Command\DeleteSiteCommand;
use Domain\Ports\SiteRepositoryInterface;

final readonly class DeleteSiteHandler
{
    public function __construct(
        private SiteRepositoryInterface $sites,
    ) {}

    public function handle(DeleteSiteCommand $command): void
    {
        $site = $this->sites->findById($command->siteId);

        if ($site === null) {
            throw new \DomainException("Site '{$command->siteId}' not found.");
        }

        $this->sites->delete($site);
    }
}
