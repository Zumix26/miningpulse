<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Listeners\CheckBatteryLevel;
use App\Listeners\SendLowBatteryNotification;
use App\Listeners\SendTrapTriggeredNotification;
use Domain\Monitoring\Events\LowBatteryDetected;
use Domain\Monitoring\Events\TrapTriggered;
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
