<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Enum\Type\IncidentType;
use Domain\Events\IncidentDetected;
use Domain\Ports\TelegramServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SendIncidentAlertNotification implements ShouldQueue
{
    public string $queue = 'notifications';

    public int $tries = 3;

    public function __construct(private readonly TelegramServiceInterface $telegram) {}

    public function handle(IncidentDetected $event): void
    {
        $label = match ($event->incidentType) {
            IncidentType::OVERHEAT => 'перегрев',
            IncidentType::SMOKE => 'дым',
            IncidentType::INTRUSION => 'несанкционированный доступ',
        };

        $this->telegram->send(
            "🔥 Обнаружен {$label} на стойке!\n".
            "Узел: <b>{$event->sensorNodeName}</b>\n".
            "Батарея: {$event->batteryLevel}%\n".
            "Время: {$event->detectedAt}"
        );
    }
}
