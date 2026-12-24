
<?php

require_once __DIR__ . "/../Model/add_user_model.php";

$errors = array();
$success = "";

$user_code = "";
$full_name = "";
$email = "";
$phone = "";
$address = "";
$role = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_code = trim($_POST["user_code"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $role = $_POST["role"] ?? "";

    // Required field validation
    if ($user_code == "") {
        $errors["user_code"] = "User ID is required.";
    }

    if ($full_name == "") {
        $errors["full_name"] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    if (strlen($password) < 8) {
        $errors["password"] = "Password must contain at least 8 characters.";
    }

    if (!in_array($role, array("Seller", "Customer", "Delivery Man"))) {
        $errors["role"] = "Select a valid user type.";
    }

    // Insert user if validation passes
    if (empty($errors)) {

        try {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            addUser(
                $conn,
                $user_code,
                $full_name,
                $email,
                $passwordHash,
                $phone,
                $address,
                $role
            );

            $success = "User added successfully!";

            // Clear form values
            $user_code = "";
            $full_name = "";
            $email = "";
            $phone = "";
            $address = "";
            $role = "";

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $errors["database"] = "User ID or email already exists.";
            } else {
                $errors["database"] = "Database error. Please try again.";
            }
        }
    }
}
?>
