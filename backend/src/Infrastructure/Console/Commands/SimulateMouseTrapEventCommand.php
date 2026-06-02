<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands;

use App\Command\RegisterRodentCatchCommand;
use App\Handler\RegisterRodentCatchHandler;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;
use Illuminate\Console\Command;

final class SimulateMouseTrapEventCommand extends Command
{
    protected $signature = 'trap:simulate-event
                            {hardware_id : Hardware ID мышеловки}
                            {--battery=85 : Уровень заряда батареи (0-100)}
                            {--rssi=-65 : Уровень сигнала в dBm}';

    protected $description = 'Симулирует срабатывание мышеловки';

    public function __construct(
        private readonly RegisterRodentCatchHandler $handler,
        private readonly DeviceRepositoryInterface $deviceRepository,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $hardwareId = $this->argument('hardware_id');
        $battery = (int) $this->option('battery');
        $rssi = (int) $this->option('rssi');

        $device = $this->deviceRepository->findByHardwareId(new HardwareId($hardwareId));

        if ($device === null) {
            $this->error("Устройство с hardware_id '{$hardwareId}' не найдено.");

            return self::FAILURE;
        }

        $this->line("  Hardware ID  : <info>{$hardwareId}</info>");
        $this->line("  Device ID    : <info>{$device->id}</info>");
        $this->line("  Battery      : <info>{$battery}%</info>");
        $this->line("  RSSI         : <info>{$rssi} dBm</info>");
        $this->newLine();

        $catch = $this->handler->handle(new RegisterRodentCatchCommand(
            trapId: $device->id,
            timestamp: time(),
            batteryLevel: $battery,
            rssi: $rssi,
            metadata: ['battery_level' => $battery, 'rssi' => $rssi],
        ));

        $this->info("Срабатывание зарегистрировано: {$catch->id}");

        return self::SUCCESS;
    }
}
