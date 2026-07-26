<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait ApiResponse
{
    public function successResponse($data = null, $message = null, $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'errors' => null,
        ], $code);
    }
    public function errorResponse($message = null, $errors = null, $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data'    => null,
            'errors'  => $errors,
        ], $code);
    }
    public function respondWithToken(string $token, string  $message, string $gaurd)
    {
        $data = [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard($gaurd)->factory()->getTTL() * 60,
            'admin' => Auth::guard($gaurd)->user()
        ];

        return $this->successResponse($data, $message);
    }
}
