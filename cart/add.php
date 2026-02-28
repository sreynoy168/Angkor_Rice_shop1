<?php
include "../config/db.php";

if(!isset($_SESSION['user_id'])){
  header("Location: ../auth/login.php");
  exit;
}

$id = (int)$_GET['id'];

$conn->query("INSERT INTO cart (user_id,product_id,qty)
VALUES ({$_SESSION['user_id']}, $id, 1)");

header("Location: view.php");
