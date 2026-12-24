
<?php

// Start the session
session_start();

// Initialize messages
$message = "";

// Set Admin Session
if (isset($_POST["start_session"])) {

    $adminName = trim($_POST["admin_name"] ?? "");

    if ($adminName != "") {

        $_SESSION["admin_name"] = $adminName;

        $message = "Admin session started successfully!";
    }
}

// Destroy Admin Session
if (isset($_POST["end_session"])) {

    session_unset();
    session_destroy();

    $message = "Admin session ended successfully!";
}

// Set Admin Cookie
if (isset($_POST["set_cookie"])) {

    $adminName = trim($_POST["cookie_name"] ?? "");

    if ($adminName != "") {

        setcookie("admin_name", $adminName, time() + (86400 * 7), "/");

        $_COOKIE["admin_name"] = $adminName;

        $message = "Admin cookie created successfully!";
    }
}

// Delete Admin Cookie
if (isset($_POST["delete_cookie"])) {

    setcookie("admin_name", "", time() - 3600, "/");

    unset($_COOKIE["admin_name"]);

    $message = "Admin cookie deleted successfully!";
}

// Get last visit information
$lastVisit = $_COOKIE["last_visit"] ?? "No previous visit recorded.";

// Update last visit cookie
setcookie("last_visit", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");

?>
<!DOCTYPE html>
<html>

<head>
    <title>Session and Cookie Management</title>
</head>

<body>

    <h1>Session and Cookie Management</h1>

    <?php if ($message != "") { ?>
        <p style="color: green;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <hr>

    <h2>PHP Session Management</h2>

    <?php if (isset($_SESSION["admin_name"])) { ?>

        <p>
            Welcome,
            <strong><?php echo htmlspecialchars($_SESSION["admin_name"]); ?></strong>
        </p>

        <form method="POST">
            <button type="submit" name="end_session">
                End Session
            </button>
        </form>

    <?php } else { ?>

        <form method="POST">

            <label>Admin Name:</label>

            <input type="text" name="admin_name" required>

            <button type="submit" name="start_session">
                Start Session
            </button>

        </form>

    <?php } ?>

    <hr>

    <h2>PHP Cookie Management</h2>

    <?php if (isset($_COOKIE["admin_name"])) { ?>

        <p>
            Remembered Admin:
            <strong><?php echo htmlspecialchars($_COOKIE["admin_name"]); ?></strong>
        </p>

        <form method="POST">
            <button type="submit" name="delete_cookie">
                Delete Cookie
            </button>
        </form>

    <?php } else { ?>

        <form method="POST">

            <label>Admin Name:</label>

            <input type="text" name="cookie_name" required>

            <button type="submit" name="set_cookie">
                Create Cookie
            </button>

        </form>

    <?php } ?>

    <hr>

    <h2>Last Visit</h2>

    <p>
        <?php echo htmlspecialchars($lastVisit); ?>
    </p>

</body>
</html>
