
<?php

require_once __DIR__ . "/../Model/manage_user_model.php";

$success = "";
$deleteError = "";

// Delete user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_user"])) {

    $user_id = (int) $_POST["user_id"];

    if ($user_id > 0) {

        try {

            $deleted = deleteUser($conn, $user_id);

            if ($deleted > 0) {
                $success = "User deleted successfully!";
            } else {
                $deleteError = "User not found or already deleted.";
            }

        } catch (mysqli_sql_exception $e) {
            $deleteError = "Unable to delete user. Please try again.";
        }

    } else {
        $deleteError = "Invalid user ID.";
    }
}

// Get search input
$search = trim($_GET["search"] ?? "");

// Retrieve users
$users = getAllUsers($conn, $search);

// Check for database errors
$userQueryError = "";

if (!$users) {
    $userQueryError = mysqli_error($conn);
}

?>
