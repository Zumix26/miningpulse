<?php

declare(strict_types=1);

namespace Domain\Entity;

final class Building
{
    public function __construct(
        public private(set) string $id,
        public private(set) string $branchId,
        public private(set) string $name,
        public private(set) string $address,
        public private(set) \DateTimeImmutable $createdAt,
    ) {}

    public static function create(string $id, string $branchId, string $name, string $address): self
    {
        return new self($id, $branchId, $name, $address, new \DateTimeImmutable());
    }
}
