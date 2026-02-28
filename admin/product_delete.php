<?php
include "../config/db.php";

$id = $_GET['id'];

// Delete order items first
$conn->query("DELETE FROM order_items WHERE product_id=$id");

// Then delete product
$conn->query("DELETE FROM products WHERE id=$id");

header("Location: products.php");
exit();
?>
