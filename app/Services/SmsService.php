<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\SmsLog;
use App\Models\Billing;
use Carbon\Carbon;

class SmsService
{
    public function messages($mobile_number,  $message, $billing, $user, $subscription , $branch ,$type , $from)
    {
        // if (!$billing) {
        //     Log::error('Billing model not found for job with mobile number ' . $mobile_number);
        //     return;
        // }

        // Perform validation on the input
        $validator = Validator::make([
            'mobile_number'     => $mobile_number,
            'message'           => $message,
            'billing_id'        => $billing,
            'client_id'         => $user,
            'branch_id'         => $branch,
            'subscription_id'   => $subscription,
            'type'              => $type,
            'from'              => $from,
        ], [
            'mobile_number'     => ['required', 'regex:/^(\+639\d{9}|9\d{9}|09\d{9})$/'], // Validate PH mobile numbers
            'message'           => 'required|string', // Enforce max 160 characters for SMS
            'billing_id'        => 'nullable',
            'client_id'         => 'required',
            'branch_id'         => 'required',
            'subscription_id'   => 'nullable',
            'type'              => 'required',
            'from'              => 'required',
        ]);

        // If mobile number is invalid, just return and do nothing
        if ($validator->fails()) {
            Log::info("Invalid sms mobile number: {$mobile_number}, with message: {$type}");
            return; // Ignore and do not proceed with sending SMS
        }

        // If Movider service is disabled, return early
        if (config('services.m360.enable') != true) {
            Log::info("m360 disabled");
            return;
        }

        $mobile_number = preg_replace('/\D+/', '', $mobile_number); // Remove all non-digit characters

        // If it starts with '0', remove it and add '63'
        if (str_starts_with($mobile_number, '0')) {
            $mobile_number = '63' . substr($mobile_number, 1);
        }

        // If it starts with '9' and is 10 digits long (e.g. '9954761765'), prepend '63'
        if (str_starts_with($mobile_number, '9') && strlen($mobile_number) == 10) {
            $mobile_number = '63' . $mobile_number;
        }

        // If it does not start with '63', add it (fallback)
        if (!str_starts_with($mobile_number, '63')) {
            $mobile_number = '63' . $mobile_number;
        }

        $formattedNumber = $mobile_number;

        if (!str_starts_with($formattedNumber, '63') || strlen($formattedNumber) !== 12) {
            // Log the error or return a message
            Log::info("Invalid mobile number: {$mobile_number}, with message: {$message}");
            return; // or return an error response if inside a function/controller
        }
        
        // Send SMS via Movider API
        try {
            $response = Http::asForm()->post('https://api.m360.com.ph/v3/api/broadcast', [ 
                'app_key' => config('services.m360.api_key'),
                'app_secret' => config('services.m360.api_secret'),
                'shortcode_mask' => $from, //name of the sender
                'msisdn' => '+' . $formattedNumber, // name of the reciever
                'content' => $message,
                'is_intl' => false 
            ]);
            Log::info($response);
            $smsLog = SmsLog::create([
                'billing_id'        => $billing,
                'client_id'         => $user,
                'branch_id'         => $branch,
                'subscription_id'   => $subscription,
                'date'              => Carbon::now(),
                'status'            => 'pending',
                'type'              => $type,
                'credit_count'      => $response->json('msgcount'),
                'mobile_number'     => $formattedNumber,
                'trans_id'          => $response->json('transid'),
                'message'           => $message
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create SMS log', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'response' => $response ?? 'No response available',
                'billing_id' => $billing ?? null,
            ]);
            Log::info("Invalid: SMS");
            return 0;
        }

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
