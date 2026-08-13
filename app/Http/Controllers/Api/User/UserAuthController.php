<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashBoard\User\CreateUserRequest;
use App\Models\User\User;
use App\Services\User\OtpService;
use App\Services\User\SmsService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAuthController extends Controller
{
    use ApiResponse;

    public function register(CreateUserRequest $request, OtpService $otpService, SmsService $smsService)
    {

        try {
            $validatedData = $request->validated();

            $user = DB::transaction(function () use ($validatedData, $otpService, $smsService) {
                $newUser = User::create($validatedData);
                $otp = $otpService->generate($newUser);
                $isSent = $smsService->sendOtp($newUser->phone, $otp);
                if (!$isSent) {
                    throw new \Exception('Failed to send OTP message.');
                }
                return $newUser;
            });
            return $this->successResponse($user, 'User registered successfully. OTP has been sent.', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Registration failed. Please try again.', 500, $e->getMessage());
        }
    }
    public function resendOtp(Request $request, OtpService $otpService, SmsService $smsService)
    {
        $request->validate([
            'phone' => 'required|string|exists:users,phone',
        ]);
        $user = User::where('phone', $request->phone)->first();

        if ($user->phone_verified_at != null) {
            return $this->errorResponse('This phone is already verified', null, 400);
        }

        $otp = $otpService->generate($user);
        $isSent = $smsService->sendOtp($user->phone, $otp);

        if (!$isSent) {
            return $this->errorResponse('Failed to resend OTP message.', null, 500);
        }
        return $this->successResponse(null, 'A new verification code has been sent.', 200);
    }
    public function verifyOtp(Request $request, OtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string|exists:users,phone',
            'otp' => 'required|integer',
        ]);

        $user = User::where('phone', $request->phone)->first();

        $isValid = $otpService->verify($user, $request->otp);

        if (!$isValid) {
            return $this->errorResponse('Invalid or expired OTP code.', null, 400);
        }
        $user->refresh();
        $token = (string) Auth::guard('user-api')->login($user);

        return $this->respondWithToken($token, 'Phone verified successfully.', 'user-api');
    }
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:13',
            'password' => 'required|string|min:6',
        ]);
        $credentials = $request->only('phone', 'password');

        $token = Auth::guard('user-api')->attempt($credentials);
        if (!$token) {
            return $this->errorResponse('Invalid phone number or password', null, 401);
        }
        $user = Auth::guard('user-api')->user();


        if ($user->phone_verified_at == null) {
            Auth::guard('user-api')->logout();
            return $this->errorResponse('Your account is not verified. Please verify your phone number first.', null, 403);
        }
        return $this->successResponse($token, 'Login successfully', 200);
    }
    public function logout()
    {
        Auth::guard('user-api')->logout();

        return $this->successResponse(null, 'Logged out successfully.', 200);
    }

    public function profile(Request $request)
    {
        $user = $request->user();

        return $this->successResponse($user, 'User profile retrieved successfully');
    }
}
