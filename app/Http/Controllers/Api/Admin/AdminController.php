<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashBoard\Admin\CreateAdminRequest;
use App\Http\Requests\DashBoard\Admin\UpdateAdminRequest;
use App\Models\Admin\Admin;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::all();
        return $this->successResponse($admins, "All Admins Retrieved Successfully");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateAdminRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $admin = Admin::create($data);

        return $this->successResponse($admin, 'Admin Created Successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin = Admin::findOrFail($id);
        return $this->successResponse($admin, 'Admin Retrieved Successfully', 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminRequest $request, string $id)
    {
        $admin = Admin::findOrFail($id);
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $admin->update($data);

        return $this->successResponse($admin, "Admin Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return $this->successResponse($admin, "Admin Deleted Successfully", 200);
    }

    public function forceDelete(string $id)
    {
        $admin = Admin::withTrashed()->findOrFail($id);
        $admin->forceDelete();

        return $this->successResponse(null, "Admin has been permanently deleted");
    }

    public function restore(string $id)
    {
        $admin = Admin::withTrashed()->findOrFail($id);
        $admin->restore();

        return $this->successResponse(null, 'Admin has been restored successfully');
    }
    public function trashed()
    {
        $trashedAdmins = Admin::onlyTrashed()->get();
        return $this->successResponse($trashedAdmins, "Trashed Admins Retrieved Successfully");
    }
}
