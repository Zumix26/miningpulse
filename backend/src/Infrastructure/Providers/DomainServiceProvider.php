<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Bus\CommandBusInterface;
use App\Command\PlaceDeviceCommand;
use App\Command\RegisterCustomerCommand;
use App\Command\RegisterGatewayCommand;
use App\Command\RegisterMouseTrapCommand;
use App\Command\RegisterPhotoTrapCommand;
use App\Command\UploadFloorPlanCommand;
use App\Handler\PlaceDeviceHandler;
use App\Handler\RegisterCustomerHandler;
use App\Handler\RegisterGatewayHandler;
use App\Handler\RegisterMouseTrapHandler;
use App\Handler\RegisterPhotoTrapHandler;
use App\Handler\UploadFloorPlanHandler;
use Domain\Ports\AnalyticsWriterInterface;
use Domain\Ports\BranchRepositoryInterface;
use Domain\Ports\BuildingRepositoryInterface;
use Domain\Ports\CustomerRepositoryInterface;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\FloorPlanRepositoryInterface;
use Domain\Ports\InsectAnalysisServiceInterface;
use Domain\Ports\RodentCatchRepositoryInterface;
use Domain\Ports\TelegramServiceInterface;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Bus\LaravelCommandBus;
use Infrastructure\Bus\LogCommandPipe;
use Infrastructure\ClickHouse\ClickHouseAnalyticsService;
use Infrastructure\ClickHouse\ClickHouseClient;
use Infrastructure\Doctrine\Repository\DoctrineBranchRepository;
use Infrastructure\Doctrine\Repository\DoctrineBuildingRepository;
use Infrastructure\Doctrine\Repository\DoctrineCustomerRepository;
use Infrastructure\Doctrine\Repository\DoctrineDeviceRepository;
use Infrastructure\Doctrine\Repository\DoctrineFloorPlanRepository;
use Infrastructure\Doctrine\Repository\DoctrineRodentCatchRepository;
use Infrastructure\Services\InsectAnalysisService;
use Infrastructure\Services\TelegramService;
use Psr\Log\LoggerInterface;

final class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ClickHouseClient::class, function () {
            return new ClickHouseClient(
                host: config('clickhouse.host'),
                port: config('clickhouse.port'),
                database: config('clickhouse.database'),
                user: config('clickhouse.user'),
                password: config('clickhouse.password'),
            );
        });

        $this->app->singleton(ClickHouseAnalyticsService::class);
        $this->app->bind(AnalyticsWriterInterface::class, ClickHouseAnalyticsService::class);

        $this->app->bind(DeviceRepositoryInterface::class, DoctrineDeviceRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, DoctrineCustomerRepository::class);
        $this->app->bind(FloorPlanRepositoryInterface::class, DoctrineFloorPlanRepository::class);
        $this->app->bind(BranchRepositoryInterface::class, DoctrineBranchRepository::class);
        $this->app->bind(BuildingRepositoryInterface::class, DoctrineBuildingRepository::class);
        $this->app->singleton(CommandBusInterface::class, LaravelCommandBus::class);
        $this->app->bind(InsectAnalysisServiceInterface::class, function () {
            return new InsectAnalysisService(config('services.insect_analysis.url'));
        });
        $this->app->bind(RodentCatchRepositoryInterface::class, DoctrineRodentCatchRepository::class);
        $this->app->bind(TelegramServiceInterface::class, function () {
            return new TelegramService(
                logger: app(LoggerInterface::class),
                chatId: config('services.telegram.chat_id', ''),
            );
        });
    }

    public function boot(): void
    {
        Bus::pipeThrough([LogCommandPipe::class]);

        Bus::map([
            RegisterMouseTrapCommand::class => RegisterMouseTrapHandler::class,
            RegisterPhotoTrapCommand::class => RegisterPhotoTrapHandler::class,
            RegisterGatewayCommand::class => RegisterGatewayHandler::class,
            RegisterCustomerCommand::class => RegisterCustomerHandler::class,
            UploadFloorPlanCommand::class => UploadFloorPlanHandler::class,
            PlaceDeviceCommand::class => PlaceDeviceHandler::class,
        ]);
    }
}
