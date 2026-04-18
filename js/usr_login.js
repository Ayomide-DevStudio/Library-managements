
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

window.onload = function (){
 
  document.addEventListener("DOMContentLoaded", function() {
    const userInput = document.getElementById("username");
    //const idInput = document.getElementById("id");
    const errorContainer = document.getElementById("errorContainer");
    const errorMessage = document.getElementById("errorMessage");

    userInput.addEventListener("input", function() {
        const userNAME = userInput.value.trim();

        if (userNAME !== "") {
            fetch("../php/user/login.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ patient_email: email }),
            })
            .then(response => {
              if (!response.ok) {
                  throw new Error('Network response was not ok');
              }
              return response.json(); // Automatically parses the JSON response
          })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    idInput.value = data.patient_id;
                    errorContainer.style.display = "none";  // Hide error message
                } else {
                    idInput.value = "";  // Clear the patient ID field
                    errorMessage.textContent = "User doesnt exist .";
                    errorContainer.style.display = "block";
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                errorMessage.textContent = "An error occurred while checking the email.";
                errorContainer.style.display = "block";
            });
        } else {
            idInput.value = "";  // Clear the patient ID field if email is empty
            errorContainer.style.display = "none";
        }
    });
});




}