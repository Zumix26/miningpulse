<?php

declare(strict_types=1);

namespace Domain\Enum\Status;

enum DeviceStatus: string
{
    case ONLINE = 'online';
    case OFFLINE = 'offline';
    case VERIFIED = 'verified';
    case IN_STOCK = 'in_stock';
    case ASSIGNED = 'assigned';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'Online',
            self::OFFLINE => 'Offline',
            self::VERIFIED => 'Verified',
            self::IN_STOCK => 'In Stock',
            self::ASSIGNED => 'Assigned',
        };
    }

    public function isAvailable(): bool
    {
        return $this === self::ONLINE;
    }
}
