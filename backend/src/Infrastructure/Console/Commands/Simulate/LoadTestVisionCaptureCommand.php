<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands\Simulate;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class LoadTestVisionCaptureCommand extends Command
{
    protected $signature = 'loadtest:vision-captures
                            {--count=50    : Количество кадров}
                            {--delay=0     : Задержка между кадрами в мс (0 = без задержки)}
                            {--nodes=5     : Сколько разных vision-узлов использовать}';

    protected $description = 'Нагрузочный тест: массовая отправка кадров vision-узлов в RabbitMQ';

    public function handle(): int
    {
        $count = (int) $this->option('count');
        $delay = (int) $this->option('delay');
        $nodeLimit = (int) $this->option('nodes');

        $hardwareIds = DB::table('devices')
            ->where('type', 'vision_node')
            ->inRandomOrder()
            ->limit($nodeLimit)
            ->pluck('hardware_id')
            ->toArray();

        if (empty($hardwareIds)) {
            $this->error('Нет vision-узлов в базе данных.');

            return self::FAILURE;
        }

        $this->info('Нагрузочный тест vision-узлов');
        $this->line("  Кадров     : <info>{$count}</info>");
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

        $jpeg = $this->generateJpeg();
        $bar = $this->output->createProgressBar($count);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | %elapsed:6s% | ~%remaining:6s%');
        $bar->start();

        $startedAt = microtime(true);
        $nodeCount = count($hardwareIds);

        for ($i = 0; $i < $count; $i++) {
            $hardwareId = $hardwareIds[$i % $nodeCount];
            $capturedAt = new \DateTimeImmutable();

            $channel->basic_publish(
                new AMQPMessage($jpeg, [
                    'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
                    'timestamp' => $capturedAt->getTimestamp(),
                ]),
                'amq.topic',
                "vision_node.{$hardwareId}",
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
        $kb = round(strlen($jpeg) / 1024, 1);

        $this->info("Готово за {$elapsed}с — {$rps} кадров/сек ({$kb} КБ каждый)");

        $channel->close();
        $connection->close();

        return self::SUCCESS;
    }

    private function generateJpeg(): string
    {
        $img = imagecreatetruecolor(640, 480);
        $bg = imagecolorallocate($img, 20, 20, 25);
        $green = imagecolorallocate($img, 80, 200, 80);
        $gray = imagecolorallocate($img, 100, 110, 120);

        imagefill($img, 0, 0, $bg);
        imagefilledrectangle($img, 200, 60, 440, 420, $gray);
        imagestring($img, 5, 10, 10, 'MININGPULSE VISION - LOAD TEST', $green);

        ob_start();
        imagejpeg($img, null, 70);
        $jpeg = ob_get_clean();
        imagedestroy($img);

        return $jpeg;
    }
}
