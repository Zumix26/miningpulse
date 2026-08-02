<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Listener\CheckBatteryLevel;
use App\Listener\DispatchVisionAnalysis;
use App\Listener\LogIncidentDetected;
use App\Listener\LogVisionCaptureReceived;
use App\Listener\SendIncidentAlertNotification;
use App\Listener\SendLowBatteryNotification;
use App\Listener\WriteIncidentEventToClickHouse;
use Domain\Events\IncidentDetected;
use Domain\Events\LowBatteryDetected;
use Domain\Events\VisionCaptureReceived;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

final class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        IncidentDetected::class => [
            LogIncidentDetected::class,
            CheckBatteryLevel::class,
            SendIncidentAlertNotification::class,
            WriteIncidentEventToClickHouse::class,
        ],
        LowBatteryDetected::class => [
            SendLowBatteryNotification::class,
        ],
        VisionCaptureReceived::class => [
            LogVisionCaptureReceived::class,
            DispatchVisionAnalysis::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
