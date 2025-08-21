<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Handle user registration.
     */
    public function signup(Request $request)
    {
        // Validate the request data
        // Laravel will handle the UNIQUE constraint validation and redirect back automatically
        $request->validate([
            'txtEmail' => 'required|email|unique:users,email',
            'txtName' => 'required|string|max:255',
            'txtPhoneNum' => 'required|numeric|unique:users,phone',
            'txtPassword' => 'required|string|min:8|confirmed',
        ]);

        // Create a new user
        $user = User::create([
            'email' => $request->input('txtEmail'),
            'name' => $request->input('txtName'),
            'phone' => $request->input('txtPhoneNum'),
            'gender' => $request->input('rdGender', 'Not given'),
            'password' => Hash::make($request->input('txtPassword')),
        ]);

        // Automatically log the user in after successful registration
        Auth::login($user);

        // Redirect to the account page to show the dashboard
        return redirect()->route('account')->with('success', 'Registration successful! Welcome, ' . $user->name . '!');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        // ... (this method remains the same as your previous working version)
        $credentials = $request->validate([
            'loginEmail' => 'required|email',
            'loginPassword' => 'required',
        ]);

        if (Auth::attempt(['email' => $credentials['loginEmail'], 'password' => $credentials['loginPassword']])) {
            $request->session()->regenerate();
            return redirect()->route('account')->with('success', 'Login successful!');
        }
        
        // If authentication fails, redirect back with an error message
        return back()->withErrors([
            'loginEmail' => 'The provided credentials do not match our records.',
        ])->onlyInput('loginEmail');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}