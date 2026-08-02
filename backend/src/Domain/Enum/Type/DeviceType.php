<?php

declare(strict_types=1);

namespace Domain\Enum\Type;

enum DeviceType: string
{
    case RACK_SENSOR_NODE = 'rack_sensor_node';
    case VISION_NODE = 'vision_node';
    case GATEWAY = 'gateway';
}
