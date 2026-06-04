<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands\Simulate;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class SimulateTrapSnapshotCommand extends Command
{
    protected $signature = 'trap:simulate-snapshot
                            {hardware_id : Hardware ID ловушки (10 символов [A-Z0-9])}
                            {--image= : Путь к JPEG-файлу (если не указан — генерируется симулированный снапшот)}';

    protected $description = 'Симулирует срабатывание фото-ловушки: публикует снапшот в amq.topic → trap_photo_inbound';

    /**
     * @throws \Exception
     */
    public function handle(): int
    {
        $hardwareId = $this->argument('hardware_id');

        if (! preg_match('/^[A-Z0-9]{10}$/', $hardwareId)) {
            $this->error('Неверный формат hardware_id. Ожидается ровно 10 символов [A-Z0-9], например: PHTO001001');

            return self::FAILURE;
        }

        $capturedAt = new \DateTimeImmutable();
        $imagePath = $this->option('image');

        if ($imagePath !== null) {
            if (! file_exists($imagePath)) {
                $this->error("Файл не найден: {$imagePath}");

                return self::FAILURE;
            }
            $body = file_get_contents($imagePath);
            $source = basename($imagePath);
        } else {
            $body = $this->generateSimulatedJpeg($hardwareId, $capturedAt);
            $source = 'generated (640×480 simulated)';
        }

        $routingKey = "photo_trap.{$hardwareId}";

        $this->line("  Hardware ID : <info>{$hardwareId}</info>");
        $this->line("  Routing key : <info>{$routingKey}</info>");
        $this->line("  Captured at : <info>{$capturedAt->format('Y-m-d H:i:s')}</info>");
        $this->line('  Payload     : <info>'.strlen($body)." байт ({$source})</info>");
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

        $message = new AMQPMessage($body, [
            'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
            'timestamp' => $capturedAt->getTimestamp(),
        ]);

        $channel->basic_publish($message, 'amq.topic', $routingKey);

        $channel->close();
        $connection->close();

        $this->info("Снапшот отправлен в amq.topic [{$routingKey}]");

        return self::SUCCESS;
    }

    private function generateSimulatedJpeg(string $hardwareId, \DateTimeImmutable $capturedAt): string
    {
        $w = 640;
        $h = 480;
        $img = imagecreatetruecolor($w, $h);

        // Фон — тёмно-зелёный (ночное зрение)
        $bg = imagecolorallocate($img, 20, 40, 20);
        $green = imagecolorallocate($img, 80, 200, 80);
        $white = imagecolorallocate($img, 220, 220, 220);
        $gray = imagecolorallocate($img, 100, 120, 100);

        imagefill($img, 0, 0, $bg);

        // Силуэт животного (простые эллипсы — тело + голова)
        imagefilledellipse($img, 320, 280, 180, 100, $gray); // тело
        imagefilledellipse($img, 230, 230, 70, 60, $gray);   // голова
        imagefilledellipse($img, 215, 215, 12, 18, $green);  // глаз левый
        imagefilledellipse($img, 245, 215, 12, 18, $green);  // глаз правый

        // Сетка (имитация ИК-сканирования)
        for ($x = 0; $x < $w; $x += 40) {
            imageline($img, $x, 0, $x, $h, imagecolorallocatealpha($img, 80, 200, 80, 110));
        }
        for ($y = 0; $y < $h; $y += 40) {
            imageline($img, 0, $y, $w, $y, imagecolorallocatealpha($img, 80, 200, 80, 110));
        }

        // HUD — текст поверх
        imagestring($img, 5, 10, 10, 'PEST CONTROL PRO', $green);
        imagestring($img, 4, 10, 35, "ID: {$hardwareId}", $green);
        imagestring($img, 4, 10, 55, $capturedAt->format('Y-m-d H:i:s'), $white);
        imagestring($img, 3, 10, 455, '● MOTION DETECTED', $green);
        imagestring($img, 3, 460, 10, 'SIM', $gray);

        ob_start();
        imagejpeg($img, null, 85);
        $jpeg = ob_get_clean();
        imagedestroy($img);

        return $jpeg;
    }
}
