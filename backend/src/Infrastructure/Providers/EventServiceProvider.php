<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Listener\CheckBatteryLevel;
use App\Listener\SendLowBatteryNotification;
use App\Listener\SendTrapTriggeredNotification;
use Domain\Events\LowBatteryDetected;
use Domain\Events\TrapTriggered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

final class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TrapTriggered::class => [
            CheckBatteryLevel::class,
            SendTrapTriggeredNotification::class,
        ],
        LowBatteryDetected::class => [
            SendLowBatteryNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
