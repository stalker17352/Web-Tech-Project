
<?php

require_once __DIR__ . "/database.php";


// READ: Get all users or search users
function getAllUsers($conn, $search = "")
{
    $sql = "SELECT user_id, user_code, full_name, email, role, status
            FROM users
            WHERE user_code LIKE ?
            OR full_name LIKE ?
            OR email LIKE ?
            ORDER BY user_id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    $searchValue = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchValue,
        $searchValue,
        $searchValue
    );

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}


// DELETE: Delete a user
function deleteUser($conn, $user_id)
{
    $sql = "DELETE FROM users WHERE user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $user_id);

    mysqli_stmt_execute($stmt);

    $deleted = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    return $deleted;
}


// READ: Get one user's information for editing
function getUserById($conn, $user_id)
{
    $sql = "SELECT user_id, user_code, full_name, email,
                   phone, address, role
            FROM users
            WHERE user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $user_id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $user;
}


// UPDATE: Edit user information
function updateUser($conn, $user_id, $full_name, $email, $phone, $address, $role)
{
    $sql = "UPDATE users
            SET full_name = ?,
                email = ?,
                phone = ?,
                address = ?,
                role = ?
            WHERE user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $full_name,
        $email,
        $phone,
        $address,
        $role,
        $user_id
    );

    mysqli_stmt_execute($stmt);

    $updated = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    return $updated;
}

?>
