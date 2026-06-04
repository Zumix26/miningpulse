<?php

declare(strict_types=1);

namespace Domain\Entity;

final class Branch
{
    public function __construct(
        public private(set) string $id,
        public private(set) string $customerId,
        public private(set) string $name,
        public private(set) \DateTimeImmutable $createdAt,
    ) {}

    public static function create(string $id, string $customerId, string $name): self
    {
        return new self($id, $customerId, $name, new \DateTimeImmutable());
    }
}
