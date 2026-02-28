<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    // $weight = $_POST['weight'];

   $image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$folder = "../img/";
$path = $folder . basename($image);

move_uploaded_file($tmp, $path);


    $conn->query("INSERT INTO products(name,price,image)
                  VALUES('$name','$price','$image')");

    header("Location: dashboard.php");
}


?>
<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<style>
body{font-family:Arial;background:#f4f4f4;padding:20px}
form{background:white;padding:20px;width:400px}
input,button{width:100%;padding:10px;margin:10px 0}
button{background:#1b3022;color:white;border:none}
</style>
</head>
<body>

<h2>➕ Add New Product</h2>

<form method="post" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Product Name" required>
<input type="number" step="0.01" name="price" placeholder="Price" required>
<!-- <input type="text" name="weight" placeholder="Weight (ex: 5kg)"> -->
<input type="file" name="image" required>
<button name="submit">Save Product</button>
</form>

</body>
</html>
