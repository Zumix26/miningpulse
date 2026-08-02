<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands\Simulate;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class SimulateRackSensorEventCommand extends Command
{
    protected $signature = 'sensor:simulate-event
                            {hardware_id : Hardware ID сенсорного узла (16 hex-символов, LoRa DevEUI)}
                            {--type=overheat : Тип инцидента (overheat|smoke|intrusion)}
                            {--battery=85 : Уровень заряда батареи (0-100)}
                            {--rssi=-65 : Уровень сигнала в dBm}';

    protected $description = 'Симулирует срабатывание сенсорного узла стойки: публикует событие в amq.topic → rack_sensor_inbound';

    /**
     * @throws \Exception
     */
    public function handle(): int
    {
        $hardwareId = $this->argument('hardware_id');
        $type = (string) $this->option('type');
        $battery = (int) $this->option('battery');
        $rssi = (int) $this->option('rssi');
        $timestamp = time();
        $routingKey = "rack_sensor.{$hardwareId}";

        $payload = json_encode([
            'hardware_id' => $hardwareId,
            'type' => $type,
            'timestamp' => $timestamp,
            'battery_level' => $battery,
            'rssi' => $rssi,
        ]);

        $this->line("  Hardware ID : <info>{$hardwareId}</info>");
        $this->line("  Routing key : <info>{$routingKey}</info>");
        $this->line("  Type        : <info>{$type}</info>");
        $this->line("  Battery     : <info>{$battery}%</info>");
        $this->line("  RSSI        : <info>{$rssi} dBm</info>");
        $this->newLine();

        $config = config('queue.connections.rabbitmq.hosts.0');

        $connection = new AMQPStreamConnection(
            host: $config['host'],
            port: (int) $config['port'],
            user: $config['user'],
            password: $config['password'],
            vhost: $config['vhost'],
        );

        $channel = $connection->channel();

        $channel->basic_publish(
            new AMQPMessage($payload, [
                'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
                'content_type' => 'application/json',
                'timestamp' => $timestamp,
            ]),
            'amq.topic',
            $routingKey,
        );

        $channel->close();
        $connection->close();

        $this->info("Событие отправлено в amq.topic [{$routingKey}]");

        return self::SUCCESS;
    }
}
