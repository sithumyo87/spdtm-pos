<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException; // Import this

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Validate the request data
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        // Attempt to log in the admin user
        if (Auth::guard('admin')->attempt([
            'email' => $request->email,
            'password' => $request->password
        ], $request->remember)) {
            // Authentication successful, redirect to the intended dashboard
            return redirect()->intended(route('dashboard.index'));
        }

        // If authentication fails, throw a validation exception
        // This will automatically redirect back with the old input and errors
        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')], // Using Laravel's default 'auth.failed' message
        ]);

        // Alternatively, you could do this if you prefer a simpler flash message,
        // but ValidationException is often preferred for consistency with other form errors.
        // return redirect()->back()
        //     ->withInput($request->only('email', 'remember'))
        //     ->withErrors(['email' => 'These credentials do not match our records.']);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/');
    }
}