<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Listener\CheckBatteryLevel;
use App\Listener\SendLowBatteryNotification;
use App\Listener\SendRodentCaughtNotification;
use Domain\Events\LowBatteryDetected;
use Domain\Events\RodentCaught;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

final class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        RodentCaught::class => [
            CheckBatteryLevel::class,
            SendRodentCaughtNotification::class,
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
