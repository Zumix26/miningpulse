<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Infrastructure\Console\Commands\ReceiveTrapSnapshotsCommand;
use Infrastructure\Console\Commands\SimulateMouseTrapEventCommand;
use Infrastructure\Console\Commands\SimulateTrapSnapshotCommand;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withCommands([
        ReceiveTrapSnapshotsCommand::class,
        SimulateTrapSnapshotCommand::class,
        SimulateMouseTrapEventCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->registered(function ($app) {
        $app->useAppPath($app->basePath('src/Application'));
    })
    ->create();
