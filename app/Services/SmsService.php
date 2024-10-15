<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SmsService
{
    public function messages($mobile_number,  $message)
    {
        // Perform validation on the input
        $validator = Validator::make([
            'mobile_number' => $mobile_number,
            'message' => $message
        ], [
            'mobile_number' => ['required', 'regex:/^(\+639\d{9}|9\d{9}|09\d{9})$/'], // Validate PH mobile numbers
            'message' => 'required|string|max:160', // Enforce max 160 characters for SMS
        ]);

        // If mobile number is invalid, just return and do nothing
        if ($validator->fails() && $validator->errors()->has('mobile_number')) {
            Log::info("Invalid mobile number: {$mobile_number}, with message: {$message}");
            return; // Ignore and do not proceed with sending SMS
        }

        // If Movider service is disabled, return early
        if (config('services.movider.enable') != true) {
            return;
        }

        // Prepare the mobile number for the SMS service (convert to international format)
        $formattedNumber = str_replace(['+63', '0'], ['63', ''], $mobile_number);

        // Ensure the number starts with '63' for API call
        if (!str_starts_with($formattedNumber, '63')) {
            // If it doesn't start with '63', it may need to be prefixed
            $formattedNumber = '63' . $formattedNumber;
        }
        
        // Send SMS via Movider API
        $response = Http::asForm()->post('https://api.movider.co/v1/sms', [
            'api_key' => config('services.movider.api_key'),
            'api_secret' => config('services.movider.api_secret'),
            'from' => config('services.movider.from'),
            'to' => '+' . $formattedNumber, // Make sure the number is in the correct format
            'text' => $message,
        ]);

        return $response->body();
    }

    // public function messages(int $mobile_number,  $message)
    // {
    //     if (config('services.movider.enable') != true) {
    //         return;
    //     }

    //     $response = Http::asForm()->post('https://api.movider.co/v1/sms', [
    //         'api_key' => config('services.movider.api_key'),
    //         'api_secret' => config('services.movider.api_secret'),
    //         'from' => config('services.movider.from'),
    //         'to' => '+63' . $mobile_number,
    //         'text' => $message,
    //     ]);

    //     return $response->body();
    // }
}
