// public/js/account_validation.js

document.addEventListener("DOMContentLoaded", function() {
    const signupForm = document.getElementById("signupForm");
    const loginForm = document.getElementById("loginForm");

    if (signupForm) {
        signupForm.addEventListener("submit", function(e) {
            const password = signupForm.password.value;
            const confirm = signupForm.password_confirmation.value;
            if (password.length < 6) {
                alert("Password must be at least 6 characters.");
                e.preventDefault();
            } else if (password !== confirm) {
                alert("Passwords do not match.");
                e.preventDefault();
            }
        });
    }

    if (loginForm) {
        loginForm.addEventListener("submit", function(e) {
            const email = loginForm.email.value;
            const password = loginForm.password.value;
            if (!email || !password) {
                alert("Please fill in all fields.");
                e.preventDefault();
            }
        });
    }
});
