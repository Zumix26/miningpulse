<?php

declare(strict_types=1);

namespace Domain\ValueObject;

use Domain\Enum\Type\ConnectionType;

final readonly class ConnectionConfig
{
    public function __construct(
        public ConnectionType $type,
        public ?string $gatewayId = null,
    ) {
        if ($this->type === ConnectionType::GATEWAY && $this->gatewayId === null) {
            throw new \DomainException('gateway_id is required for GATEWAY connection type.');
        }
    }
}
