<?php
include "../model/db.php";

session_start();
$loginError = "";

if (isset($_POST["login"])) {
    if (empty($_POST["email"])) {
        $loginError = "Email cannot be empty.";
    } elseif (empty($_POST["password"])) {
        $loginError = "Password cannot be empty.";
    } else {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $result = $mydb->checkLogin($conobj, $_POST["email"], $_POST["password"]);
        $mydb->closeConn($conobj);

        if ($result === true) {
            session_regenerate_id(true);
            $_SESSION["email"] = $_POST["email"];
            // cookie keeps only the email (never the password) for 30 days
            if (isset($_POST["remember"])) {
                setcookie("seller_email", $_POST["email"], time() + 30 * 24 * 60 * 60, "/");
            } else {
                setcookie("seller_email", "", time() - 3600, "/");
            }
            header("Location: ../view/profile.php");
            exit;
        } else {
            $loginError = "Wrong email or password.";
        }
    }
}
?>
