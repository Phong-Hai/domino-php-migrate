<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
</head>
<body>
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

    <form action="{{ route('signup') }}" method="POST" id="registrationForm">
        @csrf
        <img id="domino_logo" src="{{ asset('image/domino_logo.png') }}">
        <p>All user information will be collected by Domino's Pizza <br>All rights legally reserved</p>
        <hr>
        <h3><b>Registration</b></h3>
        <hr>     
        <br>

        <div class="row">            
            <input type="email" name="txtEmail" placeholder="Email *" required>
        </div>
        <div class="row">
            <input type="text" name="txtName" placeholder="Name *" required>
        </div>
        <div class="row">
            <input type="number" name="txtPhoneNum" placeholder="Phone Number *" required>
        </div>
        <div class="row" style="display: flex;">
            <label><input type="radio" name="rdGender" value="Male"> Male</label>
            <label><input type="radio" name="rdGender" value="Female"> Female</label>
            <label><input type="radio" name="rdGender" value="Not given" checked> Not given</label>
        </div>
        <div class="row">
            <input type="password" name="txtPassword" placeholder="Password *" required>
        </div>
        <div class="row">
            <input type="password" name="txtPassword_confirmation" placeholder="Confirm Password *" required>
        </div>

        <br><hr><br>

        <input type="submit" value="Sign Up">
    </form>

</body>
</html>
<script src="{{ asset('js/account_validation.js') }}"></script>