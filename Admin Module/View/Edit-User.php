
<?php
include "../Control/edit_user_control.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit User Information</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Edit User Information</h1>

    <nav class="navbar">
        <a href="Admin-Dashboard.php">ADMIN DASHBOARD</a>
        <a href="Manage-User.php">MANAGE USERS</a>
        <a href="Add-User.php">ADD USERS</a>
        <a href="Admin-Registration.php">ADMIN REGISTRATION</a>
    </nav>

    <div class="add-user-form">

        <?php if (!empty($success)) { ?>
            <p style="color: green;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php } ?>

        <?php if (!empty($error)) { ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <?php foreach ($errors as $message) { ?>
                <p style="color: red;">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php } ?>
        <?php } ?>

        <?php if (!empty($user)) { ?>

            <form method="POST" action="">

                <input type="hidden" name="user_id"
                    value="<?php echo (int) $user["user_id"]; ?>">

                <label>User Code</label>
                <input type="text"
                    value="<?php echo htmlspecialchars($user["user_code"]); ?>"
                    readonly>

                <label>Full Name</label>
                <input type="text" name="full_name"
                    value="<?php echo htmlspecialchars($user["full_name"]); ?>"
                    required>

                <label>Email</label>
                <input type="email" name="email"
                    value="<?php echo htmlspecialchars($user["email"]); ?>"
                    required>

                <label>Phone</label>
                <input type="text" name="phone"
                    value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>">

                <label>Address</label>
                <textarea name="address"><?php
                    echo htmlspecialchars($user["address"] ?? "");
                ?></textarea>

                <label>User Role</label>
                <select name="role" required>
                    <option value="Admin" <?php if ($user["role"] == "Admin") echo "selected"; ?>>Admin</option>
                    <option value="Seller" <?php if ($user["role"] == "Seller") echo "selected"; ?>>Seller</option>
                    <option value="Customer" <?php if ($user["role"] == "Customer") echo "selected"; ?>>Customer</option>
                    <option value="Delivery Man" <?php if ($user["role"] == "Delivery Man") echo "selected"; ?>>Delivery Man</option>
                </select>

                <button type="submit" name="update_user">
                    Update User
                </button>

            </form>

        <?php } else { ?>

            <p>User information is not available.</p>

        <?php } ?>

        <p>
            <a href="Manage-User.php">Back to Manage Users</a>
        </p>

    </div>

</body>
</html>
