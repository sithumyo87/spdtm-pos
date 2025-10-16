<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    public function __construct()
    {
        // Ensure only authenticated users (and ideally, admins) can access this
        $this->middleware('auth:admin');
        // If you have a specific 'admin' middleware or 'is_admin' check, apply it here:
        // $this->middleware('is_admin'); // Example custom middleware for admin role
    }

    /**
     * Display the authenticated admin's profile editing form.
     *
     * @return \Illuminate\View\View
     */
    public function showProfile()
    {
        $admin = Auth::user(); // Get the currently authenticated user (who should be an admin)
        return view('admin.admin_profile.show', compact('admin')); // Using 'show' for consistency
    }

    /**
     * Update the authenticated admin's profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::user(); // Get the currently authenticated user
        // Validation rules
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($admin->id), // Email must be unique, ignore current admin's email
            ],
            'current_password' => ['nullable', 'string', 'min:8'], // Required only if new password is provided
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'], // 'confirmed' checks for new_password_confirmation
        ]);

        // Update general information
        $admin->name = $request->input('name');
        $admin->email = $request->input('email');

        // Handle password update if provided
        if ($request->filled('current_password')) {
            if (!Hash::check($request->input('current_password'), $admin->password)) {
                return back()->withErrors(['current_password' => 'Your current password does not match.']);
            }
            if ($request->filled('new_password')) {
                $admin->password = Hash::make($request->input('new_password'));
            }
        } elseif ($request->filled('new_password')) {
             // If new password is provided but current password isn't
             return back()->withErrors(['current_password' => 'Please provide your current password to change it.']);
        }

        $admin->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}