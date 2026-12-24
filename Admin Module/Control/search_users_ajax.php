
<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../Model/manage_user_model.php";

try {

    // Get search text sent through AJAX
    $search = trim($_GET["search"] ?? "");

    // Search users in the database
    $result = getAllUsers($conn, $search);

    $users = array();

    // Collect user information
    while ($user = mysqli_fetch_assoc($result)) {
        $users[] = $user;
    }

    // Return results in JSON format
    echo json_encode([
        "success" => true,
        "users" => $users
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve users."
    ]);

}

?>
