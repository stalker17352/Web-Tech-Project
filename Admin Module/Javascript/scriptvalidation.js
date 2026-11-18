// Get registration form
let form = document.getElementById("registrationForm");

// Form submission
form.addEventListener("submit", function(event) {

    event.preventDefault();

    // Get input values
    let adminid = document.getElementById("adminid").value.trim();
    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm").value;
    let phone = document.getElementById("phone").value.trim();

    let address = document.getElementById("address").value.trim();
    let emergency = document.getElementById("emergency").value.trim();
    let emergencyphone = document.getElementById("emergencyphone").value.trim();

    let question = document.getElementById("question").value;
    let answer = document.getElementById("answer").value.trim();

    let photo = document.getElementById("photo").files[0];
    let documentFile = document.getElementById("document").files[0];

    let experience = document.querySelector('input[name="experience"]:checked');

    let languages = document.querySelectorAll('input[name="language"]:checked');

    let correct = document.getElementById("correct").checked;
    let terms = document.getElementById("terms").checked;

    let isValid = true;

    // Clear previous error messages
    let errors = document.querySelectorAll("form span");

    errors.forEach(function(error) {
        error.innerHTML = "";
    });

    document.getElementById("successMessage").innerHTML = "";

    // 1. Admin ID Validation
    if (adminid === "") {
        document.getElementById("adminidError").innerHTML =
            "Admin ID cannot be empty";
        isValid = false;
    }
    else if (adminid.length < 5) {
        document.getElementById("adminidError").innerHTML =
            "Admin ID must contain at least 5 characters";
        isValid = false;
    }

    // 2. Full Name Validation
    let namePattern = /^[A-Za-z ]+$/;

    if (fullname === "") {
        document.getElementById("fullnameError").innerHTML =
            "Name cannot be empty";
        isValid = false;
    }
    else if (!namePattern.test(fullname)) {
        document.getElementById("fullnameError").innerHTML =
            "Name should contain only letters";
        isValid = false;
    }

    // 3. Email Validation
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "") {
        document.getElementById("emailError").innerHTML =
            "Email cannot be empty";
        isValid = false;
    }
    else if (!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML =
            "Enter a valid email address";
        isValid = false;
    }

    // 4. Password Validation
    let passwordPattern = /^(?=.*[0-9]).{8,}$/;

    if (password === "") {
        document.getElementById("passwordError").innerHTML =
            "Password cannot be empty";
        isValid = false;
    }
    else if (!passwordPattern.test(password)) {
        document.getElementById("passwordError").innerHTML =
            "Password must contain at least 8 characters and one number";
        isValid = false;
    }

    // 5. Confirm Password Validation
    if (confirm === "") {
        document.getElementById("confirmError").innerHTML =
            "Please confirm your password";
        isValid = false;
    }
    else if (password !== confirm) {
        document.getElementById("confirmError").innerHTML =
            "Passwords do not match";
        isValid = false;
    }

    // 6. Phone Number Validation
    let phonePattern = /^[0-9]{11}$/;

    if (phone === "") {
        document.getElementById("phoneError").innerHTML =
            "Phone number cannot be empty";
        isValid = false;
    }
    else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").innerHTML =
            "Phone number must contain exactly 11 digits";
        isValid = false;
    }

    // 7. Address Validation
    if (address === "") {
        document.getElementById("addressError").innerHTML =
            "Address cannot be empty";
        isValid = false;
    }

    // 8. Work Experience Validation
    if (experience === null) {
        document.getElementById("experienceError").innerHTML =
            "Please select your work experience";
        isValid = false;
    }

    // 9. Language Validation
    if (languages.length === 0) {
        document.getElementById("languageError").innerHTML =
            "Please select at least one language";
        isValid = false;
    }

    // 10. Security Question Validation
    if (question === "") {
        document.getElementById("questionError").innerHTML =
            "Please select a security question";
        isValid = false;
    }

    // 11. Security Answer Validation
    if (answer === "") {
        document.getElementById("answerError").innerHTML =
            "Security answer cannot be empty";
        isValid = false;
    }

    // 12. Profile Picture Validation
    if (!photo) {
        document.getElementById("photoError").innerHTML =
            "Please upload a profile picture";
        isValid = false;
    }
    else if (!photo.type.startsWith("image/")) {
        document.getElementById("photoError").innerHTML =
            "Please upload a valid image";
        isValid = false;
    }

    // 13. Identity Document Validation
    if (!documentFile) {
        document.getElementById("documentError").innerHTML =
            "Please upload your identity document";
        isValid = false;
    }

    // 14. Emergency Contact Name Validation
    if (emergency === "") {
        document.getElementById("emergencyError").innerHTML =
            "Emergency contact name cannot be empty";
        isValid = false;
    }
    else if (!namePattern.test(emergency)) {
        document.getElementById("emergencyError").innerHTML =
            "Enter a valid name";
        isValid = false;
    }

    // 15. Emergency Phone Validation
    if (emergencyphone === "") {
        document.getElementById("emergencyphoneError").innerHTML =
            "Emergency phone cannot be empty";
        isValid = false;
    }
    else if (!phonePattern.test(emergencyphone)) {
        document.getElementById("emergencyphoneError").innerHTML =
            "Phone number must contain exactly 11 digits";
        isValid = false;
    }

    // 16. Information Confirmation
    if (!correct) {
        document.getElementById("correctError").innerHTML =
            "Please confirm your information";
        isValid = false;
    }

    // 17. Terms and Conditions
    if (!terms) {
        document.getElementById("termsError").innerHTML =
            "Please accept the terms and conditions";
        isValid = false;
    }

    // Final Submission Result
    if (isValid) {
        document.getElementById("successMessage").innerHTML =
            "Registration Successful!";
    }

});

// Clear messages when the form is reset
form.addEventListener("reset", function() {

    document.querySelectorAll("form span").forEach(function(error) {
        error.innerHTML = "";
    });

    document.getElementById("successMessage").innerHTML = "";

});

/*temporary 
alert("JavaScript Connected Successfully!");*/