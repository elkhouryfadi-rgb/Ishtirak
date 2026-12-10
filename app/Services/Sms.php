<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Sends a text message. Which way depends on SMS_DRIVER in .env (see config/services.php):
 *   log    -> written to storage/logs/laravel.log only (default, for testing)
 *   twilio -> sent for real through Twilio
 */
class Sms
{
    public function send(string $to, string $message): void
    {
        match (config('services.sms.driver')) {
            'twilio' => $this->sendWithTwilio($to, $message),
            default => Log::info("[SMS to {$to}] {$message}"),
        };
    }

    private function sendWithTwilio(string $to, string $message): void
    {
        $cfg = config('services.sms.twilio');

        if (empty($cfg['sid']) || empty($cfg['token']) || empty($cfg['from'])) {
            throw new RuntimeException('Twilio is not set up: fill TWILIO_SID, TWILIO_TOKEN and TWILIO_FROM in .env.');
        }

        $response = Http::asForm()
            ->withBasicAuth($cfg['sid'], $cfg['token'])
            ->timeout(15)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$cfg['sid']}/Messages.json", [
                'To' => $to,
                'From' => $cfg['from'],
                'Body' => $message,
            ]);

        if ($response->failed()) {
            throw new RuntimeException('The SMS could not be sent (Twilio error '.$response->status().').');
        }
    }
}
