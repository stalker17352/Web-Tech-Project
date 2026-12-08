<?php 
$nameError = $emailError = $genderError = $dobError = $adminidError = $passwordError = $confirmError = "";
if (isset($_POST['submit'])) {
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $adminid = $_POST['adminid'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (empty($name)) {
        $nameError = "Full Name is required";
    }

    if (empty($email)) {
        $emailError = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    if (empty($gender)) {
        $genderError = "Gender is required";
    }

    if (empty($dob)) {
        $dobError = "Date of Birth is required";
    }

    if (empty($adminid)) {
        $adminidError = "Admin ID is required";
    }

    if (empty($password)) {
        $passwordError = "Password is required";
    }

    if (empty($confirm)) {
        $confirmError = "Confirm Password is required";
    } elseif ($password !== $confirm) {
        $confirmError = "Passwords do not match";
    }
}
else
     {
    header("Location: Admin-Registration.php");
}