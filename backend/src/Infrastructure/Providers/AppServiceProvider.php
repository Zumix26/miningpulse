<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\VisionCaptureRepositoryInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Doctrine\Repository\DoctrineDeviceRepository;
use Infrastructure\Doctrine\Repository\DoctrineVisionCaptureRepository;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            DeviceRepositoryInterface::class,
            DoctrineDeviceRepository::class,
        );

        $this->app->bind(
            VisionCaptureRepositoryInterface::class,
            DoctrineVisionCaptureRepository::class,
        );
    }

    public function boot(): void
    {

        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventAccessingMissingAttributes(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());
        Factory::guessFactoryNamesUsing(function (string $modelName) {
            return 'Database\\Factories\\'.class_basename($modelName).'Factory';
        });
    }
}
