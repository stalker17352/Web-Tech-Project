
<?php

require_once __DIR__ . "/database.php";

function addUser($conn, $user_code, $full_name, $email, $password, $phone, $address, $role)
{
    $sql = "INSERT INTO users
            (user_code, full_name, email, password, phone, address, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $user_code,
        $full_name,
        $email,
        $password,
        $phone,
        $address,
        $role
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>
