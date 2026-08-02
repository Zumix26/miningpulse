<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Infrastructure\Jobs\ProcessVisionCaptureJob;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class ReceiveVisionCapturesCommand extends Command
{
    protected $signature = 'amqp:receive-vision-captures';

    protected $description = 'Receive raw JPEG captures from vision_capture_inbound and dispatch processing jobs';

    /**
     * @throws \Exception
     */
    public function handle(): void
    {
        $config = config('queue.connections.rabbitmq.hosts.0');

        $connection = new AMQPStreamConnection(
            host: $config['host'],
            port: $config['port'],
            user: $config['user'],
            password: $config['password'],
            vhost: $config['vhost'],
        );

        $channel = $connection->channel();

        $channel->basic_qos(prefetch_size: 0, prefetch_count: 1, a_global: false);

        $channel->basic_consume(
            queue: 'vision_capture_inbound',
            consumer_tag: '',
            no_local: false,
            no_ack: false,
            exclusive: false,
            nowait: false,
            callback: $this->handleMessage(...),
        );

        $this->info('Listening on vision_capture_inbound...');

        while ($channel->is_consuming()) {
            $channel->wait();
        }

        $channel->close();
        $connection->close();
    }

    private function handleMessage(AMQPMessage $message): void
    {
        $routingKey = $message->getRoutingKey();
        // routing key format: vision_node.{hardware_id}
        $segments = explode('.', $routingKey);
        $hardwareId = $segments[1] ?? null;

        if ($hardwareId === null) {
            $this->warn("Skipped: invalid routing key [{$routingKey}]");
            $message->nack(requeue: false);

            return;
        }

        try {
            $body = $message->getBody();
            $capturedAt = new \DateTimeImmutable();
            $filePath = sprintf(
                'vision-captures/%s/%s_%s.jpg',
                $hardwareId,
                $capturedAt->format('Y/m/d'),
                uniqid(),
            );

            Storage::put($filePath, $body);

            ProcessVisionCaptureJob::dispatch(
                visionNodeHardwareId: $hardwareId,
                filePath: $filePath,
                fileSize: strlen($body),
                capturedAt: $capturedAt,
            );

            $message->ack();

            $this->line("Capture saved: {$filePath}");
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $message->nack(requeue: true);
        }
    }
}
