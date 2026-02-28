<?php
session_start();
include 'config/db.php';

if(!isset($_SESSION['user_id'])) {
    echo "<script>alert('សូម Login ជាមុន');window.location='auth/login.php';</script>";
    exit();
}

$user = $_SESSION['user_id'];
$product = $_GET['id'];

$check = $conn->query("SELECT * FROM cart WHERE user_id=$user AND product_id=$product");

if($check->num_rows > 0) {
    $conn->query("UPDATE cart SET qty = qty + 1 WHERE user_id=$user AND product_id=$product");
} else {
    $conn->query("INSERT INTO cart(user_id, product_id, qty) VALUES($user, $product, 1)");
}

echo "<script>alert('បន្ថែមទៅកន្ត្រករួចរាល់!');window.location='cart.php';</script>";
