<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands;

use App\Command\RegisterIncidentEventCommand;
use App\Handler\RegisterIncidentEventHandler;
use Domain\Enum\Type\IncidentType;
use Domain\Ports\DeviceRepositoryInterface;
use Domain\ValueObject\HardwareId;
use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class ReceiveRackSensorEventsCommand extends Command
{
    protected $signature = 'amqp:receive-rack-sensor-events';

    protected $description = 'Receive rack sensor node events from rack_sensor_inbound and register incident events';

    public function __construct(
        private readonly RegisterIncidentEventHandler $handler,
        private readonly DeviceRepositoryInterface $deviceRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws \Exception
     */
    public function handle(): void
    {
        $config = config('queue.connections.rabbitmq.hosts.0');

        $connection = new AMQPStreamConnection(
            host: $config['host'],
            port: (int) $config['port'],
            user: $config['user'],
            password: $config['password'],
            vhost: $config['vhost'],
        );

        $channel = $connection->channel();

        $channel->basic_qos(prefetch_size: 0, prefetch_count: 1, a_global: false);

        $channel->basic_consume(
            queue: 'rack_sensor_inbound',
            consumer_tag: '',
            no_local: false,
            no_ack: false,
            exclusive: false,
            nowait: false,
            callback: $this->handleMessage(...),
        );

        $this->info('Listening on rack_sensor_inbound...');

        while ($channel->is_consuming()) {
            $channel->wait();
        }

        $channel->close();
        $connection->close();
    }

    private function handleMessage(AMQPMessage $message): void
    {
        $routingKey = $message->getRoutingKey();
        $data = json_decode($message->getBody(), true);
        $hardwareId = $data['hardware_id'] ?? null;

        if ($hardwareId === null) {
            $this->warn("Skipped: missing hardware_id in payload [{$routingKey}]");
            $message->nack(requeue: false);

            return;
        }

        try {
            $device = $this->deviceRepository->findByHardwareId(new HardwareId($hardwareId));

            if ($device === null) {
                $this->warn("Skipped: device not found [{$hardwareId}]");
                $message->nack(requeue: false);

                return;
            }

            $this->handler->handle(new RegisterIncidentEventCommand(
                sensorNodeId: $device->id,
                type: IncidentType::from($data['type'] ?? 'overheat'),
                timestamp: $data['timestamp'] ?? time(),
                batteryLevel: $data['battery_level'] ?? 0,
                rssi: $data['rssi'] ?? 0,
            ));

            $message->ack();

            $this->line("Incident event registered for device [{$hardwareId}]");
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $message->nack(requeue: true);
        }
    }
}
