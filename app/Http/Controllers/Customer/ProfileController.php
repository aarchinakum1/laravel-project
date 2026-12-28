<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Show Customer Profile
    public function edit()
    {
        $user = User::findOrFail(session('customer_id'));

        return view('customer.profile', compact('user'));
    }

    // Update Customer Profile
    public function update(Request $request)
    {
        $user = User::findOrFail(session('customer_id'));

        $data = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('customer.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}
