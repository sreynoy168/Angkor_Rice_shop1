<?php
include "../config/db.php";

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $product['id'] ?>">

<label>Name:</label><br>
<input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>

<label>Price:</label><br>
<input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br><br>

<label>Current Image:</label><br>
<img src="/Angkor_Rice_Shop/img/<?= $product['image'] ?>" width="150"><br><br>

<label>New Image (Optional):</label><br>
<input type="file" name="image"><br><br>

<button type="submit">Update Product</button>

</form>

</body>
</html>

