/* FoodieRest - customer-auth.js
   Quick checks in the browser BEFORE the form goes to PHP.
   PHP checks everything again on the server (the real check). */

// show errors in the red box
function showMessage(message) {
    let box = document.getElementById("formMessage");
    box.innerHTML = message;
    box.style.display = "block";
    box.style.padding = "10px";
    box.style.borderRadius = "8px";
    box.style.backgroundColor = "#FEE2E2";
    box.style.color = "#B91C1C";
}

// ---------- Customer Login ----------
function validateLogin() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (email == "" || password == "") {
        showMessage("Please enter email and password.");
        return false;   // stop: do not send the form
    }
    return true;        // ok: send the form to PHP
}

// ---------- Customer Registration ----------
function validateRegister() {
    let fullName = document.getElementById("fullName").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let address = document.getElementById("address").value;
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirmPassword").value;
    let agree = document.getElementById("agree").checked;

    let errors = [];

    if (fullName == "") {
        errors.push("Full name is required.");
    }
    if (email == "" || email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errors.push("Enter a valid email.");
    }
    if (phone.length != 11 || phone.slice(0, 2) != "01" || isNaN(phone)) {
        errors.push("Phone number must be 11 digits and start with 01.");
    }
    if (address == "") {
        errors.push("Address is required.");
    }
    if (password.length < 6) {
        errors.push("Password must be at least 6 characters.");
    }
    if (password != confirmPassword) {
        errors.push("Passwords do not match.");
    }
    if (!agree) {
        errors.push("Please agree to the terms and conditions.");
    }

    if (errors.length > 0) {
        showMessage(errors.join("<br>"));
        return false;
    }
    return true;
}
