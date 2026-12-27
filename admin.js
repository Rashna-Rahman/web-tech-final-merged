function showMessage(message) {
    let box = document.getElementById("formMessage");
    box.innerHTML = message;
    box.style.display = "block";
    box.style.padding = "10px";
    box.style.borderRadius = "8px";
    box.style.backgroundColor = "#FEE2E2";
    box.style.color = "#B91C1C";
}

function confirmDelete(what) {
    return confirm("Are you sure you want to delete this " + what + "?");
}

function filterMenu() {
    let searchText = document.getElementById("searchFood").value.toLowerCase();
    let category = document.getElementById("category").value;
    let rows = document.getElementsByClassName("food-row");
    let count = 0;

    for (let i = 0; i < rows.length; i++) {
        let nameMatch = rows[i].dataset.name.includes(searchText);
        let categoryMatch = (category == "All" || rows[i].dataset.category == category);

        if (nameMatch && categoryMatch) {
            rows[i].style.display = "";
            count++;
        } else {
            rows[i].style.display = "none";
        }
    }
    document.getElementById("foodCount").innerHTML = "All Food Items (" + count + ")";
}

function filterOrders() {
    let status = document.getElementById("statusFilter").value;
    let rows = document.getElementsByClassName("order-row");
    let count = 0;

    for (let i = 0; i < rows.length; i++) {
        if (status == "All" || rows[i].dataset.status == status) {
            rows[i].style.display = "";
            count++;
        } else {
            rows[i].style.display = "none";
        }
    }
    document.getElementById("orderCount").innerHTML = "Orders (" + count + ")";
}

function showImagePreview() {
    let image = document.getElementById("foodImage").value;
    document.getElementById("imagePreview").src = "images/" + image;
}

function validateFoodForm() {
    let foodName = document.getElementById("foodName").value;
    let category = document.getElementById("foodCategory").value;
    let price = Number(document.getElementById("price").value);

    let errors = [];
    if (foodName == "") {
        errors.push("Food name is required.");
    }
    if (category == "") {
        errors.push("Please select a category.");
    }
    if (price <= 0) {
        errors.push("Price must be more than 0.");
    }

    if (errors.length > 0) {
        showMessage(errors.join("<br>"));
        return false;
    }
    return true;
}
