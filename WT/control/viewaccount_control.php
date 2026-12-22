<?php
include __DIR__ . "/registration_control.php";
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

$message = "";
$mydb = new mydb();
$conobj = $mydb->openConn();
$old = $mydb->getSellerByEmail($conobj, $_SESSION["email"])->fetch_assoc();

if (!$old) {
    header("Location: ../control/logout_control.php");
    exit;
}

if (isset($_POST["update"])) {
    $data = readForm();
    $errors = validateSeller($data);
    $other = $mydb->getSellerByEmail($conobj, $data["email"])->fetch_assoc();
    if ($other && $other["id"] != $old["id"]) $errors[] = "This email is already used.";

    if (!$errors) {
        if ($mydb->updateSellerByID($conobj, $data, $old["id"])) {
            $_SESSION["email"] = $data["email"];
            $message = "Updated successfully.";
        }
    }
    $old = array_merge($old, $data);
}
?>
