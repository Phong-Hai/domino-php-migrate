<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Signup method (already provided by you, but fixed password hashing)
    public function signup(Request $request)
    {
        $request->validate([
            'txtEmail'    => 'required|email|unique:users,email',
            'txtName'     => 'required|string|max:255',
            'txtPhoneNum' => 'required|numeric',
            'rdGender'    => 'required',
            'txtPassword' => 'required|min:6|confirmed',
        ]);

        User::create([
            'email'    => $request->txtEmail,
            'name'     => $request->txtName,
            'phone'    => $request->txtPhoneNum,
            'gender'   => $request->rdGender,
            'password' => Hash::make($request->txtPassword), // hash password
        ]);

        return redirect()->route('account')->with('success', 'Signup successful!');
    }

    // Login method
    public function login(Request $request)
    {
        $request->validate([
            'txtEmail'    => 'required|email',
            'txtPassword' => 'required',
        ]);

        $user = User::where('email', $request->txtEmail)->first();

        if ($user && Hash::check($request->txtPassword, $user->password)) {
            Auth::login($user);
            return redirect()->route('account')->with('success', 'Login successful!');
        }

        return back()->withErrors(['txtEmail' => 'Invalid credentials'])->withInput();
    }

    // Logout method (optional)
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}


