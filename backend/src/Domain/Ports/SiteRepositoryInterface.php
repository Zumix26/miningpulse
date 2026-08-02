<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Site;

interface SiteRepositoryInterface
{
    public function save(Site $site): void;

    public function findById(string $id): ?Site;

    public function delete(Site $site): void;

    public function nextIdentity(): string;
}
