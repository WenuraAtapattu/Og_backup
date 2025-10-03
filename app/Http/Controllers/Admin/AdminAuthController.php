<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Log the admin out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Show the admin profile edit form.
     */
    public function showProfile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile.edit', compact('admin'));
    }

    /**
     * Update the admin's profile information.
     */
    public function updateProfile(Request $request)
    {
        $admin = auth('admin')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,' . $admin->id,
            'current_password' => ['required_with:new_password', 'current_password:admin'],
            'new_password' => ['nullable', 'min:8', 'confirmed', 'different:current_password'],
            'new_password_confirmation' => ['required_with:new_password', 'same:new_password']
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
            'new_password.different' => 'New password must be different from current password.',
            'new_password_confirmation.same' => 'The new password confirmation does not match.'
        ]);

        try {
            // Find the admin user by ID
            $admin = Admin::findOrFail($admin->id);
            $admin->name = $request->name;
            $admin->email = $request->email;

            // Update password if provided
            if (!empty($request->new_password)) {
                $admin->password = Hash::make($request->new_password);
            }

            // Save the admin user
            if ($admin->save()) {
                return redirect()->route('admin.profile.edit')
                    ->with('success', 'Profile updated successfully!');
            } else {
                throw new \Exception('Failed to save admin profile.');
            }
                
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error updating profile: ' . $e->getMessage());
        }
    }
}
