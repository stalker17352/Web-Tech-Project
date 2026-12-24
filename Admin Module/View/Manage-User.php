
<?php include "../Control/manage_user_control.php"; ?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header class="dashboard-header">
        <h1>ONLINE PHARMACY MANAGEMENT SYSTEM</h1>
        <p>Manage all registered users from here.</p>
    </header>

    <nav class="navbar">
        <a href="Admin-Dashboard.php">ADMIN DASHBOARD</a>
        <a href="Manage-User.php" class="active">MANAGE USERS</a>
        <a href="Add-User.php">ADD USERS</a>
        <a href="Admin-Registration.php">ADMIN REGISTRATION</a>
    </nav>

    <main class="dashboard-container">

        <h2>User List</h2>

        <p class="section-description">
            View, search and manage registered users.
        </p>

        <!-- Search Users -->
        <form method="GET" action="" class="add-user-form">

            <label>Search Users</label>

            <input
                type="text"
                name="search"
                placeholder="Search by User ID, Name or Email"
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>

            <a href="Manage-User.php">Clear Search</a>

        </form>

        <!-- Success Message -->
        <?php if (!empty($success)) { ?>

            <p class="success">
                <?php echo htmlspecialchars($success); ?>
            </p>

        <?php } ?>

        <!-- Delete Error Message -->
        <?php if (!empty($deleteError)) { ?>

            <p class="error">
                <?php echo htmlspecialchars($deleteError); ?>
            </p>

        <?php } ?>

        <section class="orders-section">

            <?php if (!empty($userQueryError)) { ?>

                <p class="error">
                    Database Error: <?php echo htmlspecialchars($userQueryError); ?>
                </p>

            <?php } else { ?>

                <div class="table-container">
                    <table class="orders-table">

                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>User Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($users) > 0) { ?>

                                <?php while ($user = mysqli_fetch_assoc($users)) { ?>

                                    <tr>

                                        <td>
                                            <?php echo htmlspecialchars($user["user_code"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user["full_name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user["email"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user["role"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($user["status"]); ?>
                                        </td>

                                        <!-- Edit and Delete User -->
                                        <td>

                                            <a href="Edit-User.php?user_id=<?php echo (int) $user["user_id"]; ?>">
                                                Edit
                                            </a>

                                            <?php if ($user["role"] != "Admin") { ?>

                                                <form method="POST" action=""
                                                    onsubmit="return confirm('Are you sure you want to delete this user?');">

                                                    <input type="hidden" name="user_id"
                                                        value="<?php echo (int) $user["user_id"]; ?>">

                                                    <button type="submit" name="delete_user">
                                                        Delete
                                                    </button>

                                                </form>

                                            <?php } else { ?>

                                                <span>Protected</span>

                                            <?php } ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="6">No users found.</td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>
                </div>

            <?php } ?>

        </section>

    </main>

    <footer class="dashboard-footer">
        <p>Online Pharmacy Management System | Admin Panel</p>
    </footer>

</body>
</html>
