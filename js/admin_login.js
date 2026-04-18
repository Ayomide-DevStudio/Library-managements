// Function to validate username
function validateUsername(username) {
    if (username === "") {
        alert("Username cannot be empty.");
        return false;
    }
    if (username.length < 3) {
        alert("Username must be at least 3 characters long.");
        return false;
    }
    return true;
}

// Function to validate password
function validatePassword(password) {
    if (password === "") {
        alert("Password cannot be empty.");
        return false;
    }
    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }
    return true;
}

// Function to validate form
function validateForm(event) {
    event.preventDefault(); // Prevent form submission until validation passes

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    // Validate username and password separately
    if (validateUsername(username) && validatePassword(password)) {
        // If both validations pass, submit the form
        document.querySelector(".login-form").submit();
    }
}

window.onload = function () {
    // Attach the validation to the form's submit button
    document.getElementById("submit_data").addEventListener("click", validateForm);
};
// Allow all to load
window.addEventListener('load', function() {
    document.body.style.visibility = 'visible';
});

window.addEventListener('load', function() {
    document.body.classList.remove('loading');
});
