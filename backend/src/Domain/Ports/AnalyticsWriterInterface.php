<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\RodentCatch;
use Domain\Entity\TrapSnapshot;

interface AnalyticsWriterInterface
{
    public function writeRodentCatch(RodentCatch $catch): void;

    public function writeTrapSnapshot(TrapSnapshot $snapshot): void;
}
