<?php

declare(strict_types=1);

namespace Domain\ValueObject;

final readonly class HardwareId
{
    public function __construct(
        public string $value
    ) {
        if (! preg_match('/^[0-9A-F]{16}$/', $value)) {
            throw new \InvalidArgumentException('Invalid hardware ID format: expected a 16-character LoRa DevEUI (hex, uppercase)');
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
