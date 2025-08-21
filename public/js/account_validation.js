// account_validation.js

// === DOM Elements ===
let loginForm = document.getElementById("loginForm");
let registrationForm = document.getElementById("registrationForm");
let showLoginBtn = document.getElementById("showLogin");
let showRegisterBtn = document.getElementById("showRegister");

// === Show/Hide Form Logic ===
showLoginBtn.addEventListener('click', () => {
    registrationForm.classList.add('hidden-form');
    loginForm.classList.remove('hidden-form');
    showLoginBtn.classList.add('active-btn');
    showRegisterBtn.classList.remove('active-btn');
});

showRegisterBtn.addEventListener('click', () => {
    loginForm.classList.add('hidden-form');
    registrationForm.classList.remove('hidden-form');
    showRegisterBtn.classList.add('active-btn');
    showLoginBtn.classList.remove('active-btn');
});

// === Registration Validation ===
let emailField = document.getElementById("txtEmail");
let nameField = document.getElementById("txtName");
let phoneNumField = document.getElementById("txtPhoneNum");
let passwordField = document.getElementById("txtPassword");
let confirmField = document.getElementById("txtConfirm");
let buttonSubmit = document.getElementById("buttonSubmit");
let registerMsg = document.getElementById("registerMsg");

buttonSubmit.addEventListener('click', function(e){
    let isValid = true;
    clearErrors();
    registerMsg.innerHTML = "";

    if(emailField.value === ""){
        showError(emailField, "Email field is required.");
        isValid = false;
    }
    if(nameField.value === ""){
        showError(nameField, "Name field is required.");
        isValid = false;
    }
    if(phoneNumField.value === ""){
        showError(phoneNumField, "Phone number is required.");
        isValid = false;
    }
    if(passwordField.value === ""){
        showError(passwordField, "Password is required.");
        isValid = false;
    }
    if(confirmField.value === ""){
        showError(confirmField, "Please confirm your password.");
        isValid = false;
    }
    if(confirmField.value !== passwordField.value && confirmField.value !== ""){
        showError(confirmField, "Your password confirmation does not match.");
        isValid = false;
    }

    if(!isValid){
        e.preventDefault();
    } else {
        // e.preventDefault(); // Keep this commented out to allow form submission
        // You can use an AJAX request here if you don't want a page reload
        registerMsg.style.color = "green";
        registerMsg.innerHTML = "✅ Registration successful!";
    }
});

// === Login Validation ===
let loginEmail = document.getElementById("loginEmail");
let loginPassword = document.getElementById("loginPassword");
let loginSubmitBtn = loginForm.querySelector('input[type="submit"]');
let loginMsg = document.getElementById("loginMsg");

loginSubmitBtn.addEventListener('click', function(e){
    let isValid = true;
    clearErrors();
    loginMsg.innerHTML = "";

    if(loginEmail.value === ""){
        showError(loginEmail, "Email field is required.");
        isValid = false;
    }
    if(loginPassword.value === ""){
        showError(loginPassword, "Password field is required.");
        isValid = false;
    }

    if(!isValid){
        e.preventDefault();
    } else {
        // e.preventDefault(); // Keep this commented out to allow form submission
        // You can use an AJAX request here if you don't want a page reload
        loginMsg.style.color = "green";
        loginMsg.innerHTML = "✅ Login successful!";
    }
});

// === Helpers ===
function clearErrors(){
    let spans = document.querySelectorAll(".error-msg");
    spans.forEach(span => span.remove());
}

function showError(inputField, message){
    let spanElement = document.createElement('span');
    spanElement.innerHTML = message;
    spanElement.style.color = "red";
    spanElement.style.fontSize = "13px";
    spanElement.classList.add("error-msg");

    let parentElement = inputField.parentElement;
    parentElement.appendChild(spanElement);
}