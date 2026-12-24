<?php

require_once "database.php";

$sql = "SELECT
    DATABASE() AS database_name,
    (SELECT COUNT(*) FROM users) AS total_users,
    (SELECT COUNT(*) FROM admin_profiles) AS total_profiles";

$result = mysqli_query($conn, $sql);

if ($result) {
    $data = mysqli_fetch_assoc($result);

    echo "<h2>PHP Database Connection Test</h2>";
    echo "Database: " . $data["database_name"] . "<br>";
    echo "Users: " . $data["total_users"] . "<br>";
    echo "Admin Profiles: " . $data["total_profiles"] . "<br>";
} else {
    echo "Query failed: " . mysqli_error($conn);
}

?>