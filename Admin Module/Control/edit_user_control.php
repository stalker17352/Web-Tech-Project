
<?php

require_once __DIR__ . "/../Model/manage_user_model.php";

$errors = array();
$success = "";

// Get user ID from URL or form submission
$user_id = (int) ($_GET["user_id"] ?? $_POST["user_id"] ?? 0);

// Get the user's existing information
$user = null;

if ($user_id > 0) {
    $user = getUserById($conn, $user_id);
}

if (!$user) {
    $errors[] = "User not found.";
}

// Update user information when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_user"]) && $user) {

    // Get submitted values
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $role = trim($_POST["role"] ?? "");

    // Keep submitted values in the form
    $user["full_name"] = $full_name;
    $user["email"] = $email;
    $user["phone"] = $phone;
    $user["address"] = $address;
    $user["role"] = $role;

    // Validate full name
    if ($full_name == "") {
        $errors[] = "Full name is required.";
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    // Validate role
    $validRoles = array("Admin", "Seller", "Customer", "Delivery Man");

    if (!in_array($role, $validRoles)) {
        $errors[] = "Select a valid user role.";
    }

    // Update database if there are no errors
    if (empty($errors)) {

        try {

            $updated = updateUser(
                $conn,
                $user_id,
                $full_name,
                $email,
                $phone,
                $address,
                $role
            );

            if ($updated > 0) {
                $success = "User information updated successfully!";
            } else {
                $success = "No changes were made.";
            }

            // Reload updated information
            $user = getUserById($conn, $user_id);

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $errors[] = "This email address is already used by another user.";
            } else {
                $errors[] = "Unable to update user information. Please try again.";
            }
        }
    }
}

?>
