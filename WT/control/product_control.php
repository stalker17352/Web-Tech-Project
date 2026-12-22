<?php
include "../model/db.php";
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

$mydb = new mydb();
$conobj = $mydb->openConn();
$seller = $mydb->getSellerByEmail($conobj, $_SESSION["email"])->fetch_assoc();
if (!$seller) {
    header("Location: ../control/logout_control.php");
    exit;
}
$sid = $seller["id"];
$categories = ["Tablet", "Syrup", "Injection", "Baby Care", "Medical Device"];
$errors = [];
$form = ["id" => "", "name" => "", "category" => "Tablet", "price" => "", "quantity" => ""];

// Delete
if (isset($_POST["delete"])) {
    $mydb->deleteProduct($conobj, (int) $_POST["delete"], $sid);
    header("Location: ../view/products.php");
    exit;
}

// Add or Update
if (isset($_POST["save"])) {
    foreach ($form as $key => $v) {
        $form[$key] = trim($_POST[$key] ?? "");
    }
    if (strlen($form["name"]) < 2 || strlen($form["name"]) > 100) $errors[] = "Product name must be 2-100 characters.";
    if (!in_array($form["category"], $categories)) $errors[] = "Select a valid category.";
    if (!is_numeric($form["price"]) || $form["price"] <= 0 || $form["price"] > 1000000) $errors[] = "Price must be greater than 0.";
    if (!preg_match("/^[0-9]{1,6}$/", $form["quantity"])) $errors[] = "Quantity must be a whole number.";

    if (!$errors) {
        if ($form["id"] === "") {
            $ok = $mydb->insertProduct($conobj, $sid, $form["name"], $form["category"], $form["price"], $form["quantity"]);
        } else {
            $ok = $mydb->updateProduct($conobj, (int) $form["id"], $sid, $form["name"], $form["category"], $form["price"], $form["quantity"]);
        }
        if ($ok) {
            header("Location: ../view/products.php");
            exit;
        }
        $errors[] = "Could not save the product.";
    }
} elseif (isset($_GET["edit"])) {
    // load one product into the form
    $row = $mydb->getProductByID($conobj, (int) $_GET["edit"], $sid)->fetch_assoc();
    if ($row) $form = $row;
}

// Read / Search
$search = trim($_GET["search"] ?? "");
$products = $mydb->getProducts($conobj, $sid, $search);
?>
