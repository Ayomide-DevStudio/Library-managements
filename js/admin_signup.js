// Function to validate username
function validateUsername(username) {
    if (username.trim() === "") {
        alert("Username cannot be empty.");
        return false;
    }
    if (username.length < 3) {
        alert("Username must be at least 3 characters long.");
        return false;
    }
    return true;
}

// Function to validate staff ID
function validateStaffId(staffId) {
    if (staffId.trim() === "") {
        alert("Staff ID cannot be empty.");
        return false;
    }
    if (!/^\d+$/.test(staffId)) {
        alert("Staff ID must be a number.");
        return false;
    }
    return true;
}

// Function to validate password
function validatePassword(password) {
    if (password.trim() === "") {
        alert("Password cannot be empty.");
        return false;
    }
    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }
    return true;
}

// Function to validate email
function validateEmail(email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }
    return true;
}

// Function to validate the entire form
function validateForm(event) {
    event.preventDefault(); // Prevent form submission until validation passes

    const username = document.getElementById("username").value;
    const staffId = document.getElementById("staff_id").value;
    const password = document.getElementById("password").value;
    const email = document.getElementById("email").value;

    // Validate username, staff ID, password, and email separately
    if (validateUsername(username) && validateStaffId(staffId) && validatePassword(password) && validateEmail(email)) {
        // If all validations pass, submit the form
        document.querySelector(".login-form").submit();
    }
}

window.onload = function () {
    // Attach the validation to the form's submit button
    document.getElementById("register_new").addEventListener("click", validateForm);
};

// Allow all to load
window.addEventListener('load', function() {
    document.body.style.visibility = 'visible';
});

window.addEventListener('load', function() {
    document.body.classList.remove('loading');
});
