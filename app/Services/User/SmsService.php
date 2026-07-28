<?php

namespace App\Services\User;

use Illuminate\Support\Facades\Log;

class SmsService
{
    public function sendOtp($phone, $code)
    {
        Log::info("OTP for phone: {$phone} is {$code}");
        return true;
    }
}
