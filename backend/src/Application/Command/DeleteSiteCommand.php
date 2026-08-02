<?php

declare(strict_types=1);

namespace App\Command;

final readonly class DeleteSiteCommand
{
    public function __construct(
        public string $siteId,
    ) {}
}
