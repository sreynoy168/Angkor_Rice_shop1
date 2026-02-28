<?php
include "../config/db.php";

$id = $_GET['id'];

$product = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();

$imagePath = $_SERVER['DOCUMENT_ROOT'] . "/Angkor_Rice_Shop/img/" . $product['image'];
if(file_exists($imagePath)) {
    unlink($imagePath);
}

$conn->query("DELETE FROM products WHERE id=$id");

header("Location: admin.php");
