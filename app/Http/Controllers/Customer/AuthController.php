<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('customer.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Session::forget('admin_id');
        Session::put('customer_id', $user->id);
        Session::regenerate();

        return redirect('/')->with('success', 'Registration successful!');
    }

    public function showLogin()
    {
        return view('customer.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ]);
        }

        if ($user->email === 'admin@gmail.com') {
            return back()->withErrors([
                'email' => 'Admin account cannot login as customer.',
            ]);
        }

        Session::forget('admin_id');
        Session::put('customer_id', $user->id);
        Session::regenerate();

        return redirect('/')->with('success', 'Login successful!');
    }

    public function logout()
    {
        Session::invalidate();
        Session::regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
