<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Seller</title>
    <link rel="stylesheet" type="text/css" href="../css/mystyle.css">
</head>
<body>
<div class="box">
<h1>Search Seller</h1>
<input type="text" id="searchkey" placeholder="Type owner name or shop name" onkeyup="loaddata()">
<div id="result"></div>
<p><a href="profile.php">Back to Profile</a></p>
</div>
<script src="../js/myjs.js"></script>
</body>
</html>
