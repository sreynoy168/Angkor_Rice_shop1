<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Products</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #224229; color: white; }
        a { padding: 6px 10px; text-decoration: none; color: white; border-radius: 4px; }
        .edit { background: #b58e58; }
        .delete { background: #c0392b; }
        .add { background: #224229; display: inline-block; margin-bottom: 10px; }
        img { width: 80px; border-radius: 5px; }
    </style>
</head>
<body>

<h2>Product Management</h2>

<a href="product_add.php" class="add">+ Add Product</a>

<table>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td>
        <img src="../img/<?= $row['image'] ?>">

    </td>
    <td><?= $row['name'] ?></td>
    <td>$<?= $row['price'] ?></td>
    <td>
        <a href="product_edit.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
        <a href="product_delete.php?id=<?= $row['id'] ?>" class="delete"
           onclick="return confirm('Delete this product?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
