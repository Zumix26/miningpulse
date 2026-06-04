<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands\Simulate;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class LoadTestSnapshotCommand extends Command
{
    protected $signature = 'loadtest:snapshots
                            {--count=50    : Количество снапшотов}
                            {--delay=0     : Задержка между снапшотами в мс (0 = без задержки)}
                            {--traps=5     : Сколько разных ловушек использовать}';

    protected $description = 'Нагрузочный тест: массовая отправка снапшотов фотоловушек в RabbitMQ';

    public function handle(): int
    {
        $count = (int) $this->option('count');
        $delay = (int) $this->option('delay');
        $trapLimit = (int) $this->option('traps');

        $hardwareIds = DB::table('devices')
            ->where('type', 'photo_trap')
            ->inRandomOrder()
            ->limit($trapLimit)
            ->pluck('hardware_id')
            ->toArray();

        if (empty($hardwareIds)) {
            $this->error('Нет фотоловушек в базе данных.');

            return self::FAILURE;
        }

        $this->info('Нагрузочный тест фотоловушек');
        $this->line("  Снапшотов  : <info>{$count}</info>");
        $this->line('  Ловушек    : <info>'.count($hardwareIds).'</info>');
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
        $trapCount = count($hardwareIds);

        for ($i = 0; $i < $count; $i++) {
            $hardwareId = $hardwareIds[$i % $trapCount];
            $capturedAt = new \DateTimeImmutable();

            $channel->basic_publish(
                new AMQPMessage($jpeg, [
                    'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
                    'timestamp' => $capturedAt->getTimestamp(),
                ]),
                'amq.topic',
                "photo_trap.{$hardwareId}",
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

        $this->info("Готово за {$elapsed}с — {$rps} снапшотов/сек ({$kb} КБ каждый)");

        $channel->close();
        $connection->close();

        return self::SUCCESS;
    }

    private function generateJpeg(): string
    {
        $img = imagecreatetruecolor(640, 480);
        $bg = imagecolorallocate($img, 20, 40, 20);
        $green = imagecolorallocate($img, 80, 200, 80);
        $gray = imagecolorallocate($img, 100, 120, 100);

        imagefill($img, 0, 0, $bg);
        imagefilledellipse($img, 320, 280, 180, 100, $gray);
        imagefilledellipse($img, 230, 230, 70, 60, $gray);
        imagestring($img, 5, 10, 10, 'PEST CONTROL PRO - LOAD TEST', $green);

        ob_start();
        imagejpeg($img, null, 70);
        $jpeg = ob_get_clean();
        imagedestroy($img);

        return $jpeg;
    }
}
