<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin wrapper around the Telegram Bot API.
 *
 * If credentials are missing the notifier turns into a no-op so that an
 * unset bot never blocks the booking flow.
 */
class TelegramNotifier
{
    public function __construct(
        protected ?string $token  = null,
        protected ?string $chatId = null,
    ) {
        $this->token  = $token  ?: (string) config('services.telegram.token');
        $this->chatId = $chatId ?: (string) config('services.telegram.chat_id');
    }

    /**
     * True when both token and chat id are configured.
     */
    public function isConfigured(): bool
    {
        return $this->token !== '' && $this->chatId !== '';
    }

    /**
     * Send a Markdown-formatted message to the configured chat.
     * Returns true on success, false otherwise.
     */
    public function send(string $message): bool
    {
        if (! $this->isConfigured()) {
            Log::info('Telegram skipped: bot is not configured.');

            return false;
        }

        try {
            $response = Http::timeout(5)
                ->asForm()
                ->post("https://api.telegram.org/bot{$this->token}/sendMessage", [
                    'chat_id'    => $this->chatId,
                    'text'       => $message,
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => true,
                ]);

            if (! $response->ok()) {
                Log::warning('Telegram send failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Telegram exception: '.$e->getMessage());

            return false;
        }
    }
}
