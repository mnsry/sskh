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
     * @param string $phoneNumber شماره گیرنده (مثل 09123456789 یا +989123456789)
     * @param string $text متن پیام
     * @return bool
     */
    public function send(string $phoneNumber, string $text): bool
    {
        $phoneNumber = $this->normalizePhoneNumber($phoneNumber);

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

    /**
     * تبدیل فرمت شماره داخلی ایران (09xxxxxxxxx) به فرمت بین‌المللی E.164 (+989xxxxxxxxx)
     * که سرور SMSGate الزامی می‌کند.
     *
     * @param string $phoneNumber
     * @return string
     */
    protected function normalizePhoneNumber(string $phoneNumber): string
    {
        if (preg_match('/^0(9\d{9})$/', $phoneNumber, $matches)) {
            return '+98' . $matches[1];
        }

        return $phoneNumber;
    }
}