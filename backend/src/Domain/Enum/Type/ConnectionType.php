<?php

declare(strict_types=1);

namespace Domain\Enum\Type;

enum ConnectionType: string
{
    case NETWORK = 'network';
    case GATEWAY = 'gateway';
}
