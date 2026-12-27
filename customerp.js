/* FoodieRest - customerp.js (My Profile)
   Quick check in the browser BEFORE the form goes to PHP.
   PHP checks again and saves the changes in the database. */

// show an error in the red box
function showMessage(message) {
    let box = document.getElementById("formMessage");
    box.innerHTML = message;
    box.style.display = "block";
    box.style.backgroundColor = "#FEE2E2";
    box.style.color = "#B91C1C";
}

function validateProfile() {
    let fullName = document.getElementById("fullName").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let address = document.getElementById("address").value.trim();

    if (fullName == "" || address == "") {
        showMessage("Name and address cannot be empty.");
        return false;
    }

    if (phone.length != 11 || phone.slice(0, 2) != "01" || isNaN(phone)) {
        showMessage("Phone number must be 11 digits and start with 01.");
        return false;
    }

    return true;
}
