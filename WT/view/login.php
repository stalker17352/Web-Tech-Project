<?php include "../control/login_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" type="text/css" href="../css/mystyle.css">
</head>
<body>
    <div class="box">
    <h1>Seller Login</h1>
    <span class="error"><?php echo $loginError; ?></span>

    <form action="" method="post">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_COOKIE["seller_email"] ?? ""); ?>">
        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password">
        <br><br>

        <label><input type="checkbox" name="remember" <?php echo isset($_COOKIE["seller_email"]) ? "checked" : ""; ?>> Remember Me</label>
        <br><br>

        <input type="submit" name="login" value="Login">
        <input type="reset" value="Clear Form">
    </form>

    <p>New here? <a href="registration.php">Register</a></p>
    </div>
</body>
</html>
