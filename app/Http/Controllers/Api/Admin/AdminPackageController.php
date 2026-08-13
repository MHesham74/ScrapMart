<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment\Package;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = Package::latest()->get();
        return $this->successResponse($packages, 'Packages retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:10',
            'coins' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);
        $package = Package::create($validatedData);
        return $this->successResponse($package, 'Package created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Package $package)
    {
        return $this->successResponse($package, 'Package retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Package $package)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:10',
            'coins' => 'sometimes|integer|min:1',
            'is_active' => 'sometimes|boolean',
        ]);

        $package->update($validatedData);
        return $this->successResponse($package, 'Package updated successfully', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        $package->delete();
        return $this->successResponse(null, 'Package deleted successfully');
    }

    public function toggleActive(Package $package)
    {
        $package->update([
            'is_active' => !$package->is_active,
        ]);

        $status = $package->is_active ? 'Activated' : 'Deactivated';
        return $this->successResponse($package, "Package {$status} successfully");
    }
}
