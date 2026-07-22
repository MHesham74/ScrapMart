<?php

namespace App\Http\Controllers\DashBoard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard.admin-auth.login');
    }
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors([
            'email' => "email or password is not correct"
        ])->onlyInput('email');
    }
    public function logout()
    {
        if (Auth::guard('admin')->check()) {

            Auth::guard('admin')->logout();
            return redirect()->route('admin.login');
        } else {
            return redirect()->route("admin.login");
        }
    }
}
