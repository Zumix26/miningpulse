<?php

declare(strict_types=1);

namespace Domain\ValueObject;

final readonly class HardwareId
{
    public function __construct(
        public string $value
    ) {
        if (! preg_match('/^[A-Z0-9]{10}$/', $value)) {
            throw new \InvalidArgumentException('Invalid hardware ID format');
        }
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
