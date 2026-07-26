<?php

namespace App\Http\Controllers\Api\Admin;

use App\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    use ApiResponse;
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        $token = Auth::guard('admin-api')->attempt($credentials);

        if (!$token) {
            return $this->errorResponse("Invalid Email Or Password", null, 401);
        }
        return $this->respondWithToken($token, "Login Successfully", "admin-api");
    }
    public function me()
    {
        $admin = Auth::guard('admin-api')->user();
        return $this->successResponse($admin, 'Admin Retrieved Successfully');
    }
    public function logout()
    {
        Auth::guard('admin-api')->logout();
        return $this->successResponse(message: 'logout successfully');
    }
}
