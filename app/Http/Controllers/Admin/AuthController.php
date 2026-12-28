<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;

class AuthController extends Controller
{
    // Show Admin Login Page
    public function showLogin()
    {
        return view('admin.login');
    }

    // Admin Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password.'
            ])->withInput($request->only('email'));
        }

        Session::forget('customer_id');

        Session::put('admin_id', $admin->id);
        Session::put('admin_name', $admin->name);
        Session::put('admin_email', $admin->email);

        Session::regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Welcome ' . $admin->name . '!');
    }

    // Admin Logout
    public function logout()
    {
        Session::forget([
            'admin_id',
            'admin_name',
            'admin_email'
        ]);

        Session::regenerate();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Logged out successfully!');
    }
}
