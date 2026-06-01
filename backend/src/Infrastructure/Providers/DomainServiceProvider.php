<?php

declare(strict_types=1);

namespace Infrastructure\Providers;

use App\Bus\CommandBusInterface;
use App\Command\RegisterCustomerCommand;
use App\Command\RegisterGatewayCommand;
use App\Command\RegisterMouseTrapCommand;
use App\Command\RegisterPhotoTrapCommand;
use App\Handler\RegisterCustomerHandler;
use App\Handler\RegisterGatewayHandler;
use App\Handler\RegisterMouseTrapHandler;
use App\Handler\RegisterPhotoTrapHandler;
use Domain\Ports\CustomerRepositoryInterface;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\Ports\InsectAnalysisServiceInterface;
use Domain\Ports\RodentCatchRepositoryInterface;
use Domain\Ports\TelegramServiceInterface;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Bus\LaravelCommandBus;
use Infrastructure\Bus\LogCommandPipe;
use Infrastructure\Doctrine\Repository\DoctrineCustomerRepository;
use Infrastructure\Doctrine\Repository\DoctrineDeviceRepository;
use Infrastructure\Doctrine\Repository\DoctrineRodentCatchRepository;
use Infrastructure\Services\InsectAnalysisService;
use Infrastructure\Services\TelegramService;

final class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DeviceRepositoryInterface::class, DoctrineDeviceRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, DoctrineCustomerRepository::class);
        $this->app->singleton(CommandBusInterface::class, LaravelCommandBus::class);
        $this->app->bind(InsectAnalysisServiceInterface::class, function () {
            return new InsectAnalysisService(config('services.insect_analysis.url'));
        });
        $this->app->bind(RodentCatchRepositoryInterface::class, DoctrineRodentCatchRepository::class);
        $this->app->bind(TelegramServiceInterface::class, function () {
            return new TelegramService(
                logger: app(\Psr\Log\LoggerInterface::class),
                botToken: config('services.telegram.bot_token', ''),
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
        ]);
    }
}
