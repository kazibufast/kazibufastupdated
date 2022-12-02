<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SmsService
{
    public function messages(int $mobile_number, string $message)
    {
        if (config('services.movider.enable') != true) {
            return;
        }

        $response = Http::asForm()->post('https://api.movider.co/v1/sms', [
            'api_key' => config('services.movider.api_key'),
            'api_secret' => config('services.movider.api_secret'),
            'from' => config('services.movider.from'),
            'to' => '+63' . $mobile_number,
            'text' => $message,
        ]);

        return $response->body();
    }
}
