<?php include "../control/product_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products</title>
    <link rel="stylesheet" type="text/css" href="../css/mystyle.css">
</head>
<body>
<h2>My Products</h2>

<form id="productForm" action="products.php" method="post" novalidate>
<?php foreach ($errors as $e) { echo "<p class='error'>$e</p>"; } ?>
<p class="error" id="product_error"></p>
<fieldset>
<legend><?php echo $form["id"] === "" ? "Add Product" : "Edit Product"; ?></legend>
<input type="hidden" name="id" value="<?php echo htmlspecialchars($form["id"]); ?>">
<table>
<tr>
 <td><label for="name">Name:</label></td>
 <td><input type="text" id="name" name="name" value="<?php echo htmlspecialchars($form["name"]); ?>"></td>
 <td><label for="category">Category:</label></td>
 <td><select id="category" name="category">
 <?php foreach ($categories as $c) { $sel = $form["category"] == $c ? "selected" : ""; echo "<option $sel>$c</option>"; } ?>
 </select></td>
</tr>
<tr>
 <td><label for="price">Price (Tk):</label></td>
 <td><input type="text" id="price" name="price" value="<?php echo htmlspecialchars($form["price"]); ?>"></td>
 <td><label for="quantity">Quantity:</label></td>
 <td><input type="text" id="quantity" name="quantity" value="<?php echo htmlspecialchars($form["quantity"]); ?>"></td>
</tr>
</table>
<input type="submit" name="save" value="<?php echo $form["id"] === "" ? "Add" : "Update"; ?>">
<a href="products.php">Cancel</a>
</fieldset>
</form>
<br>

<div class="box center">
<form action="products.php" method="get">
    <input type="text" name="search" placeholder="Search by name or category" value="<?php echo htmlspecialchars($search); ?>">
    <input type="submit" value="Search">
</form>
<?php if ($products->num_rows == 0) { echo "<p>No products found.</p>"; } else { ?>
<table class="info">
<tr><th>Name</th><th>Category</th><th>Price</th><th>Qty</th><th>Action</th></tr>
<?php while ($p = $products->fetch_assoc()) { ?>
<tr>
 <td><?php echo htmlspecialchars($p["name"]); ?></td>
 <td><?php echo htmlspecialchars($p["category"]); ?></td>
 <td><?php echo htmlspecialchars($p["price"]); ?></td>
 <td><?php echo (int) $p["quantity"]; ?></td>
 <td>
  <a href="products.php?edit=<?php echo (int) $p["id"]; ?>">Edit</a>
  <form action="products.php" method="post" style="all:unset" onsubmit="return confirm('Delete this product?')">
   <button type="submit" name="delete" value="<?php echo (int) $p["id"]; ?>">Delete</button>
  </form>
 </td>
</tr>
<?php } ?>
</table>
<?php } ?>
<p><a href="profile.php">Back to Profile</a></p>
</div>
<script src="../js/myjs.js"></script>
</body>
</html>
