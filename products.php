
<?php
include "config.php";
$products = $conn->query("SELECT * FROM products");
?>

<h2>Product Manager</h2>
<a href="add_product.php">Add Product</a>
<table border="1">
<tr>
<th>Name</th><th>Price</th><th>Image</th><th>Action</th>
</tr>
<?php while($row = $products->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td>$<?= $row['price'] ?></td>
<td><img src="../images/<?= $row['image'] ?>" width="50"></td>
<td>
<a href="edit_product.php?id=<?= $row['id'] ?>">Edit</a> | 
<a href="delete_product.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
