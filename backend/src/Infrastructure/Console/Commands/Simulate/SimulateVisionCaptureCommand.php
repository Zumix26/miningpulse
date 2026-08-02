<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands\Simulate;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class SimulateVisionCaptureCommand extends Command
{
    protected $signature = 'vision:simulate-capture
                            {hardware_id : Hardware ID vision-узла (16 hex-символов [0-9A-F], LoRa DevEUI)}
                            {--image= : Путь к JPEG-файлу (если не указан — генерируется симулированный кадр)}';

    protected $description = 'Симулирует захват кадра vision-узлом: публикует кадр в amq.topic → vision_capture_inbound';

    /**
     * @throws \Exception
     */
    public function handle(): int
    {
        $hardwareId = $this->argument('hardware_id');

        if (! preg_match('/^[0-9A-F]{16}$/', $hardwareId)) {
            $this->error('Неверный формат hardware_id. Ожидается ровно 16 символов [0-9A-F], например: A1B2C3D4E5F60718');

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

        $routingKey = "vision_node.{$hardwareId}";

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

        $this->info("Кадр отправлен в amq.topic [{$routingKey}]");

        return self::SUCCESS;
    }

    private function generateSimulatedJpeg(string $hardwareId, \DateTimeImmutable $capturedAt): string
    {
        $w = 640;
        $h = 480;
        $img = imagecreatetruecolor($w, $h);

        // Фон — тёмно-серый (серверная стойка ночью)
        $bg = imagecolorallocate($img, 20, 20, 25);
        $green = imagecolorallocate($img, 80, 200, 80);
        $white = imagecolorallocate($img, 220, 220, 220);
        $gray = imagecolorallocate($img, 100, 110, 120);

        imagefill($img, 0, 0, $bg);

        // Силуэт стойки (прямоугольники — юниты ASIC)
        for ($i = 0; $i < 6; $i++) {
            imagefilledrectangle($img, 200, 60 + $i * 60, 440, 100 + $i * 60, $gray);
        }

        // Сетка (имитация ИК-сканирования)
        for ($x = 0; $x < $w; $x += 40) {
            imageline($img, $x, 0, $x, $h, imagecolorallocatealpha($img, 80, 200, 80, 110));
        }
        for ($y = 0; $y < $h; $y += 40) {
            imageline($img, 0, $y, $w, $y, imagecolorallocatealpha($img, 80, 200, 80, 110));
        }

        // HUD — текст поверх
        imagestring($img, 5, 10, 10, 'MININGPULSE VISION', $green);
        imagestring($img, 4, 10, 35, "ID: {$hardwareId}", $green);
        imagestring($img, 4, 10, 55, $capturedAt->format('Y-m-d H:i:s'), $white);
        imagestring($img, 3, 10, 455, '● MONITORING', $green);
        imagestring($img, 3, 460, 10, 'SIM', $gray);

        ob_start();
        imagejpeg($img, null, 85);
        $jpeg = ob_get_clean();
        imagedestroy($img);

        return $jpeg;
    }
}
