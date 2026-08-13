<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Payment\Package;
use App\Traits\ApiResponse;

class UserPackageController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $packages = Package::where('is_active', '1')->get();
        return $this->successResponse($packages, 'Packages retrieved successfully');
    }
}
