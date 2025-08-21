<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function signup(Request $request)
    {
        // Step 1: Validate input
        $request->validate([
            'txtEmail'    => 'required|email|unique:users,email',
            'txtName'     => 'required|string|max:255',
            'txtPhoneNum' => 'required|numeric',
            'rdGender'    => 'required',
            'txtPassword' => 'required|min:6|confirmed',
        ]);

        // Step 2: Insert into database
        User::create([
            'email'    => $request->txtEmail,
            'name'     => $request->txtName,
            'phone'    => $request->txtPhoneNum,
            'gender'   => $request->rdGender,
            'password' => $request->txtPassword, // will be auto-hashed
        ]);


        // Step 3: Redirect back with success
        return redirect()->route('account')->with('success', 'Signup successful!');
    }
}
