<?php
include_once "../model/db.php";

// read all text fields of the form
function readForm()
{
    $fields = ["owner_name", "shop_name", "shop_type", "email", "phone"];
    $data = [];
    foreach ($fields as $f) {
        $data[$f] = trim($_POST[$f] ?? "");
    }
    return $data;
}

// PHP validation (same rules as myjs.js)
function validateSeller($d)
{
    $errors = [];
    $mobile = "/^01[3-9][0-9]{8}$/";
    if (!preg_match("/^[A-Za-z]+( [A-Za-z]+)*$/", $d["owner_name"])) $errors[] = "Owner name should contain only letters.";
    if (strlen($d["shop_name"]) < 3) $errors[] = "Shop name must contain at least 3 characters.";
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match($mobile, $d["phone"])) $errors[] = "Phone must be 11 digits and start with 01.";
    return $errors;
}

$errors = [];
$old = [];

if (isset($_POST["submit"])) {
    $old = readForm();
    $old["userid"] = trim($_POST["userid"] ?? "");
    $password = $_POST["password"] ?? "";
    $errors = validateSeller($old);

    if (!preg_match("/^[0-9]{2,15}$/", $old["userid"])) $errors[] = "User ID must be 2-15 digits (numbers only).";
    if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) $errors[] = "Password needs at least 6 characters and one number.";
    if ($password !== ($_POST["confirm_password"] ?? "")) $errors[] = "Passwords do not match.";

    if (!$errors) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();

        if ($mydb->getSellerByUserID($conobj, $old["userid"])->num_rows > 0) {
            $errors[] = "This User ID is already taken.";
        } elseif ($mydb->getSellerByEmail($conobj, $old["email"])->num_rows > 0) {
            $errors[] = "This email is already registered.";
        } else {
            $data = $old;
            $data["password"] = password_hash($password, PASSWORD_DEFAULT);
            if ($mydb->insertSeller($conobj, $data)) {
                header("Location: ../view/submit.php");
                exit;
            }
            $errors[] = "Registration failed.";
        }
        $mydb->closeConn($conobj);
    }
}
?>