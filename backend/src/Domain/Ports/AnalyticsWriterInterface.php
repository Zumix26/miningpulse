<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\IncidentEvent;
use Domain\Entity\VisionCapture;

interface AnalyticsWriterInterface
{
    public function writeIncidentEvent(IncidentEvent $incident): void;

    public function writeVisionCapture(VisionCapture $capture): void;
}
