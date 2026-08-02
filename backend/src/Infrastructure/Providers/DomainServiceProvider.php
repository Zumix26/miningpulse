<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Bus\CommandBusInterface;
use App\Command\CreateSiteCommand;
use App\Command\DeleteSiteCommand;
use App\Command\PlaceDeviceCommand;
use App\Command\RegisterCustomerCommand;
use App\Command\RegisterGatewayCommand;
use App\Command\RegisterIncidentEventCommand;
use App\Command\RegisterRackSensorNodeCommand;
use App\Command\RegisterVisionNodeCommand;
use App\Command\UploadRackLayoutCommand;
use App\Handler\CreateSiteHandler;
use App\Handler\DeleteSiteHandler;
use App\Handler\PlaceDeviceHandler;
use App\Handler\RegisterCustomerHandler;
use App\Handler\RegisterGatewayHandler;
use App\Handler\RegisterIncidentEventHandler;
use App\Handler\RegisterRackSensorNodeHandler;
use App\Handler\RegisterVisionNodeHandler;
use App\Handler\UploadRackLayoutHandler;
use Domain\Ports\AnalyticsWriterInterface;
use Domain\Ports\CustomerRepositoryInterface;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\FacilityRepositoryInterface;
use Domain\Ports\IncidentEventRepositoryInterface;
use Domain\Ports\RackLayoutRepositoryInterface;
use Domain\Ports\SiteRepositoryInterface;
use Domain\Ports\TelegramServiceInterface;
use Domain\Ports\VisionAnalysisServiceInterface;
use Domain\Ports\VisionCaptureRepositoryInterface;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Bus\LaravelCommandBus;
use Infrastructure\Bus\LogCommandPipe;
use Infrastructure\ClickHouse\ClickHouseAnalyticsService;
use Infrastructure\ClickHouse\ClickHouseClient;
use Infrastructure\Doctrine\Repository\DoctrineCustomerRepository;
use Infrastructure\Doctrine\Repository\DoctrineDeviceRepository;
use Infrastructure\Doctrine\Repository\DoctrineFacilityRepository;
use Infrastructure\Doctrine\Repository\DoctrineIncidentEventRepository;
use Infrastructure\Doctrine\Repository\DoctrineRackLayoutRepository;
use Infrastructure\Doctrine\Repository\DoctrineSiteRepository;
use Infrastructure\Doctrine\Repository\DoctrineVisionCaptureRepository;
use Infrastructure\Services\TelegramService;
use Infrastructure\Services\VisionAnalysisService;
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
        $this->app->bind(RackLayoutRepositoryInterface::class, DoctrineRackLayoutRepository::class);
        $this->app->bind(SiteRepositoryInterface::class, DoctrineSiteRepository::class);
        $this->app->bind(FacilityRepositoryInterface::class, DoctrineFacilityRepository::class);
        $this->app->singleton(CommandBusInterface::class, LaravelCommandBus::class);
        $this->app->bind(VisionAnalysisServiceInterface::class, function () {
            return new VisionAnalysisService(config('services.vision_analysis.url'));
        });
        $this->app->bind(IncidentEventRepositoryInterface::class, DoctrineIncidentEventRepository::class);
        $this->app->bind(VisionCaptureRepositoryInterface::class, DoctrineVisionCaptureRepository::class);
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
            RegisterRackSensorNodeCommand::class => RegisterRackSensorNodeHandler::class,
            RegisterVisionNodeCommand::class => RegisterVisionNodeHandler::class,
            RegisterGatewayCommand::class => RegisterGatewayHandler::class,
            RegisterCustomerCommand::class => RegisterCustomerHandler::class,
            RegisterIncidentEventCommand::class => RegisterIncidentEventHandler::class,
            UploadRackLayoutCommand::class => UploadRackLayoutHandler::class,
            CreateSiteCommand::class => CreateSiteHandler::class,
            DeleteSiteCommand::class => DeleteSiteHandler::class,
            PlaceDeviceCommand::class => PlaceDeviceHandler::class,
        ]);
    }
}
