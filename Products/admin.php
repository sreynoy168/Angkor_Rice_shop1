<?php
session_start();
include "../config/db.php";

$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Product Manager</title>
<style>
table {
    width: 90%;
    margin: 30px auto;
    border-collapse: collapse;
}
th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}
img {
    width: 80px;
    border-radius: 5px;
}
a {
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
    color: white;
}
.edit { background: green; }
.delete { background: red; }
</style>
</head>
<body>

<h2 style="text-align:center">Admin Product Manager</h2>

<table>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php while($row = $products->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td>
        <img src="/Angkor_Rice_Shop/img/<?= $row['image'] ?>">
    </td>
    <td><?= $row['name'] ?></td>
    <td>$<?= $row['price'] ?></td>
    <td>
        <a class="edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="delete" href="delete.php?id=<?= $row['id'] ?>" 
           onclick="return confirm('Are you sure to delete this product?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
