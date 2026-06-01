<?php

declare(strict_types=1);

namespace Infrastructure\Services;

use Domain\Ports\TelegramServiceInterface;
use Psr\Log\LoggerInterface;

final readonly class TelegramService implements TelegramServiceInterface
{
    public function __construct(
        private LoggerInterface $logger,
        private string $botToken,
        private string $chatId,
    ) {}

    public function send(string $message): void
    {
        // Stub: log instead of sending real Telegram message
        $this->logger->info('Telegram stub: would send message', [
            'chat_id' => $this->chatId,
            'message' => $message,
        ]);

        // TODO: replace with real implementation
        // Http::post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
        //     'chat_id' => $this->chatId,
        //     'text'    => $message,
        //     'parse_mode' => 'HTML',
        // ]);
    }
}
