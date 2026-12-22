<?php include "../control/registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Registration</title>
    <link rel="stylesheet" type="text/css" href="../css/mystyle.css">
</head>
<body>
<h2>Online Medicine Shop - Seller Registration</h2>
<form action="" method="post">
<?php foreach ($errors as $e) { echo "<p class='error'>$e</p>"; } ?>

                                                                                          
<fieldset>
<legend>Account Information</legend>
<table>
<tr>
 <td><label for="userid">User ID:</label></td>
 <td><input type="text" id="userid" name="userid"  value="<?php echo htmlspecialchars($old["userid"] ?? ""); ?>"></td>
 <td><label for="password">Password:</label></td>
 <td><input type="password" id="password" name="password" ></td>
</tr>
<tr>
 <td><label for="confirm_password">Confirm Password:</label></td>
 <td><input type="password" id="confirm_password" name="confirm_password" ></td>
</tr>
</table>
</fieldset>
<br>

<fieldset>
<legend>Shop Information</legend>
<table>
<tr>
 <td><label for="owner_name">Owner Name:</label></td>
 <td><input type="text" id="owner_name" name="owner_name"  value="<?php echo htmlspecialchars($old["owner_name"] ?? ""); ?>"></td>
 <td><label for="shop_name">Shop Name:</label></td>
 <td><input type="text" id="shop_name" name="shop_name"  value="<?php echo htmlspecialchars($old["shop_name"] ?? ""); ?>"></td>
</tr>
<tr>
 <td><label for="shop_type">Shop Type:</label></td>
 <td>
 <select id="shop_type" name="shop_type">
 <option value="pharmacy" <?php echo ($old["shop_type"] ?? "") == "pharmacy" ? "selected" : ""; ?>>Pharmacy</option>
 <option value="wholesaler" <?php echo ($old["shop_type"] ?? "") == "wholesaler" ? "selected" : ""; ?>>Wholesaler</option>
 <option value="distributor" <?php echo ($old["shop_type"] ?? "") == "distributor" ? "selected" : ""; ?>>Distributor</option>
 <option value="manufacturer" <?php echo ($old["shop_type"] ?? "") == "manufacturer" ? "selected" : ""; ?>>Manufacturer</option>
 </select>
 </td>
 <td><label for="email">Email:</label></td>
 <td><input type="email" id="email" name="email"  value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>"></td>
</tr>
<tr>
 <td><label for="phone">Phone:</label></td>
 <td><input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>"></td>
</tr>
</table>
</fieldset>
<br>
<input type="submit" name="submit" value="Register">
<input type="reset" value="Reset">
</form>
<p class="center"><a href="login.php">Login</a> | <a href="home.php">Home</a></p>
<script src="../js/myjs.js"></script>
</body>
</html>
