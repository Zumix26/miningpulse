<?php

declare(strict_types=1);

namespace Domain\Enum\Type;

enum IncidentType: string
{
    case OVERHEAT = 'overheat';
    case SMOKE = 'smoke';
    case INTRUSION = 'intrusion';

    public function label(): string
    {
        return match ($this) {
            self::OVERHEAT => 'Overheat',
            self::SMOKE => 'Smoke',
            self::INTRUSION => 'Intrusion',
        };
    }
}
