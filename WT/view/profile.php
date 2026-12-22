<?php include "../control/viewaccount_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../css/mystyle.css">
</head>
<body>
<div class="box center">
    <h2>Welcome, <?php echo htmlspecialchars($old["owner_name"]); ?></h2>
    <p>Seller Dashboard</p>

    <table class="info">
        <tr><th>Shop Name</th><td><?php echo htmlspecialchars($old["shop_name"]); ?></td></tr>
        <tr><th>Shop Type</th><td><?php echo htmlspecialchars(ucfirst($old["shop_type"])); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($old["email"]); ?></td></tr>
        <tr><th>Phone</th><td><?php echo htmlspecialchars($old["phone"]); ?></td></tr>
    </table>

    <h3>Products I Sell</h3>
    <div class="items">
    <?php
    $products = $mydb->getProducts($conobj, $old["id"]);
    if ($products->num_rows == 0) { echo "<p>No products added yet.</p>"; }
    while ($p = $products->fetch_assoc()) { echo "<span>" . htmlspecialchars($p["name"]) . "</span>"; }
    ?>
    </div>

    <div class="menu">
        <a href="products.php">My Products</a>
        <a href="viewaccount.php">View Account</a>
        <a href="searchuser.php">Search Seller</a>
        <a href="../control/logout_control.php">Log Out</a>
    </div>
</div>
</body>
</html>