<?php

declare(strict_types=1);

namespace Domain\Entity;

final class Facility
{
    public function __construct(
        public private(set) string $id,
        public private(set) string $siteId,
        public private(set) string $name,
        public private(set) string $address,
        public private(set) \DateTimeImmutable $createdAt,
    ) {}

    public static function create(string $id, string $siteId, string $name, string $address): self
    {
        return new self($id, $siteId, $name, $address, new \DateTimeImmutable());
    }
}
