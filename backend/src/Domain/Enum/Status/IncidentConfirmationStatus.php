<?php

declare(strict_types=1);

namespace Domain\Enum\Status;

enum IncidentConfirmationStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case FALSE_POSITIVE = 'false_positive';
    case RESOLVED = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending confirmation',
            self::CONFIRMED => 'Confirmed',
            self::FALSE_POSITIVE => 'False positive',
            self::RESOLVED => 'Resolved',
        };
    }

    public function isOpen(): bool
    {
        return $this === self::PENDING || $this === self::CONFIRMED;
    }
}
