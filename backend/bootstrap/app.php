<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Infrastructure\Console\Commands\ReceiveRackSensorEventsCommand;
use Infrastructure\Console\Commands\ReceiveVisionCapturesCommand;
use Infrastructure\Console\Commands\Simulate\LoadTestRackSensorCommand;
use Infrastructure\Console\Commands\Simulate\LoadTestVisionCaptureCommand;
use Infrastructure\Console\Commands\Simulate\SimulateRackSensorEventCommand;
use Infrastructure\Console\Commands\Simulate\SimulateVisionCaptureCommand;
use Infrastructure\Http\Middleware\ValidateGatewaySignature;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withCommands([
        ReceiveVisionCapturesCommand::class,
        ReceiveRackSensorEventsCommand::class,
        SimulateVisionCaptureCommand::class,
        SimulateRackSensorEventCommand::class,
        LoadTestRackSensorCommand::class,
        LoadTestVisionCaptureCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'gateway.signature' => ValidateGatewaySignature::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->registered(function ($app) {
        $app->useAppPath($app->basePath('src/Application'));
    })
    ->create();
