<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Page</title>
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    {{-- Main Container --}}
    <div class="account-container">

        {{-- Show success message --}}
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Conditional content based on authentication status --}}
        @if (auth()->check())
            {{-- User is logged in, show dashboard content --}}
            <div class="dashboard-content">
                <h1>Welcome, {{ auth()->user()->name }}!</h1>
                <p>You have successfully logged in.</p>
                <a href="{{ route('logout') }}">Logout</a>
            </div>
        @else
            {{-- User is a guest, show login/registration forms --}}
            <img id="domino_logo" src="{{ asset('image/domino_logo.png') }}">
            <p>All user information will be collected by Domino's Pizza <br>All rights legally reserved</p>

            {{-- Buttons to switch between forms --}}
            <div class="form-toggle-buttons">
                <button id="showLogin" class="active-btn">LOGIN</button>
                <button id="showRegister">REGISTRATION</button>
            </div>

            {{-- Login Form --}}
            <form action="{{ route('login') }}" method="POST" id="loginForm" class="account-form">
                @csrf
                <hr>
                <h3><b>Login</b></h3>
                <hr>
                <br>
                <div class="row">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="loginEmail" name="loginEmail" placeholder="Email *" required>
                </div>
                <div class="row">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="loginPassword" name="loginPassword" placeholder="Password *" required>
                </div>
                <br><hr><br>
                <input type="submit" value="Log In">
                <div id="loginMsg"></div>
            </form>

            {{-- Registration Form --}}
            <form action="{{ route('signup') }}" method="POST" id="registrationForm" class="account-form hidden-form">
                @csrf
                <hr>
                <h3><b>Registration</b></h3>
                <hr>
                <br>
                <div class="row">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="txtEmail" name="txtEmail" placeholder="Email *" required>
                </div>
                <div class="row">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="txtName" name="txtName" placeholder="Name *" required>
                </div>
                <div class="row">
                    <i class="fa-solid fa-phone"></i>
                    <input type="number" id="txtPhoneNum" name="txtPhoneNum" placeholder="Phone Number *" required>
                </div>
                <div class="row gender-options">
                    <label><input type="radio" name="rdGender" value="Male"> Male</label>
                    <label><input type="radio" name="rdGender" value="Female"> Female</label>
                    <label><input type="radio" name="rdGender" value="Not given" checked> Not given</label>
                </div>
                <div class="row">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="txtPassword" name="txtPassword" placeholder="Password *" required>
                </div>
                <div class="row">
                    <i class="fa-solid fa-unlock-keyhole"></i>
                    <input type="password" id="txtConfirm" name="txtPassword_confirmation" placeholder="Confirm Password *" required>
                </div>
                <br><hr><br>
                <input type="submit" id="buttonSubmit" value="Sign Up">
                <div id="registerMsg"></div>
            </form>
        @endif
    </div>
</body>
</html>
<script src="{{ asset('js/account_validation.js') }}"></script>