<?php

namespace App\Services;

use AndroidSmsGateway\Client;
use AndroidSmsGateway\Domain\MessageBuilder;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client(
            config('services.smsgate.username'),
            config('services.smsgate.password'),
            config('services.smsgate.url')
        );
    }

    /**
     * ارسال پیامک به یک شماره
     *
     * @param string $phoneNumber شماره گیرنده (مثل 09123456789)
     * @param string $text متن پیام
     * @return bool
     */
    public function send(string $phoneNumber, string $text): bool
    {
        try {
            $message = (new MessageBuilder($text, [$phoneNumber]))
                ->setWithDeliveryReport(true)
                ->build();

            $state = $this->client->SendMessage($message);

            Log::info('SMS sent successfully', [
                'message_id' => $state->ID(),
                'state' => $state->State(),
                'to' => $phoneNumber,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('SMS sending failed', [
                'error' => $e->getMessage(),
                'to' => $phoneNumber,
            ]);

            return false;
        }
    }
}
