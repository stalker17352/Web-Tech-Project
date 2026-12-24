
<?php include "../Control/add_user_control.php"; ?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Users</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header class="dashboard-header">
        <h1>ONLINE PHARMACY MANAGEMENT SYSTEM</h1>
        <p>Add a new user to the system.</p>
    </header>

    <nav class="navbar">
        <a href="Admin-Dashboard.php">ADMIN DASHBOARD</a>
        <a href="Manage-User.php">MANAGE USERS</a>
        <a href="Add-User.php" class="active">ADD USERS</a>
        <a href="Admin-Registration.php">ADMIN REGISTRATION</a>
    </nav>

    <main class="dashboard-container">

        <h2>Add New User</h2>

        <p class="section-description">
            Enter the details below to create a new user account.
        </p>

        <?php if ($success != "") { ?>
            <p class="success">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <?php foreach ($errors as $error) { ?>
                <p class="error">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php } ?>
        <?php } ?>

        <section class="orders-section">

            <form method="POST" action="" class="add-user-form">

                <label>User ID</label>
                <input type="text" name="user_code"
                    value="<?php echo htmlspecialchars($user_code); ?>"
                    placeholder="Example: U0004" required>

                <label>Full Name</label>
                <input type="text" name="full_name"
                    value="<?php echo htmlspecialchars($full_name); ?>"
                    placeholder="Enter full name" required>

                <label>Email</label>
                <input type="email" name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    placeholder="Enter email" required>

                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Minimum 8 characters" required>

                <label>Phone</label>
                <input type="text" name="phone"
                    value="<?php echo htmlspecialchars($phone); ?>"
                    placeholder="Enter phone number">

                <label>Address</label>
                <textarea name="address"
                    placeholder="Enter address"><?php echo htmlspecialchars($address); ?></textarea>

                <label>User Type</label>
                <select name="role" required>
                    <option value="">Select User Type</option>
                    <option value="Seller">Seller</option>
                    <option value="Customer">Customer</option>
                    <option value="Delivery Man">Delivery Man</option>
                </select>

                <button type="submit">Add User</button>

            </form>

        </section>

    </main>

    <footer class="dashboard-footer">
        <p>Online Pharmacy Management System | Admin Panel</p>
    </footer>

</body>
</html>
