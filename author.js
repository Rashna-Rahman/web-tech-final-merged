/* FoodieRest - author.js (Forgot Password)
   Quick check in the browser BEFORE the form goes to PHP.
   PHP checks again and changes the password in the database. */

// show an error in the red box
function showMessage(message) {
    let box = document.getElementById("formMessage");
    box.innerHTML = message;
    box.style.display = "block";
    box.style.backgroundColor = "#FEE2E2";
    box.style.color = "#B91C1C";
}

function validateForgot() {
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let newPassword = document.getElementById("newPassword").value;

    if (email == "" || email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        showMessage("Enter a valid email address.");
        return false;   // stop: do not send the form
    }

    if (phone.length != 11 || phone.slice(0, 2) != "01" || isNaN(phone)) {
        showMessage("Phone number must be 11 digits and start with 01.");
        return false;
    }

    if (newPassword.length < 6) {
        showMessage("New password must be at least 6 characters.");
        return false;
    }

    return true;        // ok: send the form to PHP
}
