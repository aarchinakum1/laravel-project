<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Admin;

class ProfileController extends Controller
{
    // Display Admin Profile
    public function edit()
    {
        $admin = Admin::findOrFail(session('admin_id'));

        return view('admin.profile.edit', compact('admin'));
    }

    // Update Admin Profile
    public function update(Request $request)
    {
        $admin = Admin::findOrFail(session('admin_id'));

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],

            'password' => 'nullable|string|min:8|confirmed',

            'current_password' => 'required_with:password',
        ]);

        // Check Current Password
        if ($request->filled('password')) {

            if (!Hash::check($request->current_password, $admin->password)) {
                return back()
                    ->withErrors([
                        'current_password' => 'Current password is incorrect.',
                    ])
                    ->withInput();
            }

            $admin->password = Hash::make($request->password);
        }

        // Update Admin Details
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        $admin->save();

        // Update Session Details
        session([
            'admin_name' => $admin->name,
            'admin_email' => $admin->email,
        ]);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Admin profile updated successfully!');
    }
}
