<?php

declare(strict_types=1);

namespace App\Listener;

use Domain\Events\RodentCaught;
use Domain\Ports\TelegramServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SendRodentCaughtNotification implements ShouldQueue
{
    public string $queue = 'notifications';

    public int $tries = 3;

    public function __construct(private readonly TelegramServiceInterface $telegram) {}

    public function handle(RodentCaught $event): void
    {
        $this->telegram->send(
            "🐭 Ловушка сработала!\n" .
            "Ловушка: <b>{$event->trapName}</b>\n" .
            "Батарея: {$event->batteryLevel}%\n" .
            "Время: {$event->caughtAt}"
        );
    }
}
