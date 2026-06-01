<?php

declare(strict_types=1);

namespace Infrastructure\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Infrastructure\Jobs\ProcessTrapSnapshotJob;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class ReceiveTrapSnapshotsCommand extends Command
{
    protected $signature = 'amqp:receive-trap-snapshots';

    protected $description = 'Receive raw JPEG snapshots from trap_photo_inbound and dispatch processing jobs';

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
            queue: 'trap_photo_inbound',
            consumer_tag: '',
            no_local: false,
            no_ack: false,
            exclusive: false,
            nowait: false,
            callback: $this->handleMessage(...),
        );

        $this->info('Listening on trap_photo_inbound...');

        while ($channel->is_consuming()) {
            $channel->wait();
        }

        $channel->close();
        $connection->close();
    }

    private function handleMessage(AMQPMessage $message): void
    {
        $routingKey = $message->getRoutingKey();
        // routing key format: photo_trap.{hardware_id}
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
                'trap-snapshots/%s/%s_%s.jpg',
                $hardwareId,
                $capturedAt->format('Y/m/d'),
                uniqid(),
            );

            Storage::put($filePath, $body);

            ProcessTrapSnapshotJob::dispatch(
                trapHardwareId: $hardwareId,
                filePath: $filePath,
                fileSize: strlen($body),
                capturedAt: $capturedAt,
            );

            $message->ack();

            $this->line("Snapshot saved: {$filePath}");
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $message->nack(requeue: true);
        }
    }
}
