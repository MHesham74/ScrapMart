<?php

namespace App\Http\Controllers\DashBoard\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashBoard\Admin\CreateAdminRequest;
use App\Http\Requests\DashBoard\Admin\UpdateAdminRequest;
use App\Models\Admin\Admin;
use Illuminate\Http\Request;
use \Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Admin::all();
        return view('dashboard.admin.index', ["admins" => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateAdminRequest $request)
    {
        $admin = new Admin;
        $admin->name = $request->name;
        $admin->phone = $request->phone;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);

        $admin->save();

        return redirect()->route('admin.index')->with(['success' => 'admin saved successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Admin::FindOrFail($id);
        return view('dashboard.admin.edit', ['data' => $admin]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminRequest $request, string $id)
    {
        $admin = Admin::FindOrFail($id);

        $admin->name = $request->name;
        $admin->phone = $request->phone;
        $admin->email = $request->email;

        $admin->save();


        return redirect()->route('admin.index')->with(['success' => 'admin updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = Admin::FindOrFail($id);

        $admin->delete();

        return redirect()->route('admin.index')->with(['success' => 'admin deleted successfully']);
    }
}
