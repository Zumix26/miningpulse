<?php

declare(strict_types=1);

namespace Domain\Enum\Type;

enum DeviceType: string
{
    case MOUSE_TRAP = 'mouse_trap';
    case BAIT_STATION = 'bait_station';
    case PHOTO_TRAP = 'photo_trap';
    case GATEWAY = 'gateway';
}
