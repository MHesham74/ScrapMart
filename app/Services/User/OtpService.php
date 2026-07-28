<?php

namespace App\Services\User;

use App\Models\User\OtpCode;
use App\Models\User\User;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function generate(User $user)
    {
        OtpCode::where("user_id", $user->id)->delete();
        $code = rand(100000, 999999);

        OtpCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
        ]);

        return $code;
    }

    public function verify(User $user, $code)
    {
        $otp = OtpCode::where('user_id', $user->id)->latest()->first();

        if (!$otp || $otp->expires_at->isPast()) {
            return false;
        }

        if (Hash::check($code, $otp->code)) {
            $otp->update(['verfied_at' => now()]);
            $user->update(['phone_verified_at' => now()]);
            return true;
        }

        return false;
    }
}
