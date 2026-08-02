<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands\Simulate;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Random\RandomException;

final class LoadTestRackSensorCommand extends Command
{
    protected $signature = 'loadtest:rack-sensors
                            {--count=100   : Количество событий}
                            {--delay=0     : Задержка между событиями в мс (0 = без задержки)}
                            {--sensors=10  : Сколько разных сенсорных узлов использовать}';

    protected $description = 'Нагрузочный тест: массовая отправка событий сенсорных узлов стоек в RabbitMQ';

    /**
     * @throws RandomException
     * @throws \Exception
     */
    public function handle(): int
    {
        $count = (int) $this->option('count');
        $delay = (int) $this->option('delay');
        $sensorLimit = (int) $this->option('sensors');

        $hardwareIds = DB::table('devices')
            ->where('type', 'rack_sensor_node')
            ->inRandomOrder()
            ->limit($sensorLimit)
            ->pluck('hardware_id')
            ->toArray();

        if (empty($hardwareIds)) {
            $this->error('Нет сенсорных узлов в базе данных.');

            return self::FAILURE;
        }

        $types = ['overheat', 'smoke', 'intrusion'];

        $this->info('Нагрузочный тест сенсорных узлов');
        $this->line("  Событий    : <info>{$count}</info>");
        $this->line('  Узлов      : <info>'.count($hardwareIds).'</info>');
        $this->line("  Задержка   : <info>{$delay} мс</info>");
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

        $bar = $this->output->createProgressBar($count);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | %elapsed:6s% | ~%remaining:6s%');
        $bar->start();

        $startedAt = microtime(true);
        $sensorCount = count($hardwareIds);

        for ($i = 0; $i < $count; $i++) {
            $hardwareId = $hardwareIds[$i % $sensorCount];
            $timestamp = time();

            $payload = json_encode([
                'hardware_id' => $hardwareId,
                'type' => $types[array_rand($types)],
                'timestamp' => $timestamp,
                'battery_level' => random_int(20, 100),
                'rssi' => random_int(-100, -40),
            ]);

            $channel->basic_publish(
                new AMQPMessage($payload, [
                    'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
                    'content_type' => 'application/json',
                    'timestamp' => $timestamp,
                ]),
                'amq.topic',
                "rack_sensor.{$hardwareId}",
            );

            $bar->advance();

            if ($delay > 0) {
                usleep($delay * 1000);
            }
        }

        $bar->finish();
        $this->newLine(2);

        $elapsed = round(microtime(true) - $startedAt, 2);
        $rps = $elapsed > 0 ? round($count / $elapsed, 1) : '∞';

        $this->info("Готово за {$elapsed}с — {$rps} событий/сек");

        $channel->close();
        $connection->close();

        return self::SUCCESS;
    }
}
