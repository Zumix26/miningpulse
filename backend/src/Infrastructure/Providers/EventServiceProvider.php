<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Listener\CheckBatteryLevel;
use App\Listener\DispatchInsectAnalysis;
use App\Listener\LogRodentCaught;
use App\Listener\LogTrapSnapshotReceived;
use App\Listener\SendLowBatteryNotification;
use App\Listener\SendRodentCaughtNotification;
use App\Listener\WriteRodentCatchToClickHouse;
use Domain\Events\LowBatteryDetected;
use Domain\Events\RodentCaught;
use Domain\Events\TrapSnapshotReceived;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

final class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        RodentCaught::class => [
            LogRodentCaught::class,
            CheckBatteryLevel::class,
            SendRodentCaughtNotification::class,
            WriteRodentCatchToClickHouse::class,
        ],
        LowBatteryDetected::class => [
            SendLowBatteryNotification::class,
        ],
        TrapSnapshotReceived::class => [
            LogTrapSnapshotReceived::class,
            DispatchInsectAnalysis::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
