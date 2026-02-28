<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];


    if($_FILES['image']['name']){
      $image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$folder = "../uploads/";
$path = $folder . basename($image);

move_uploaded_file($tmp, $path);

        $conn->query("UPDATE products SET name='$name', price='$price',  image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price', WHERE id=$id");
    }

    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<style>
body{font-family:Arial;background:#f4f4f4;padding:20px}
form{background:white;padding:20px;width:400px}
input,button{width:100%;padding:10px;margin:10px 0}
button{background:#1b3022;color:white;border:none}
img{height:80px}
</style>
</head>
<body>

<h2>✏ Edit Product</h2>

<form method="post" enctype="multipart/form-data">
<input type="text" name="name" value="<?=$product['name']?>" required>
<input type="number" step="0.01" name="price" value="<?=$product['price']?>" required>

<img src="../img/<?=$product['image']?>"><br>
<input type="file" name="image">

<button name="update">Update Product</button>
</form>

</body>
</html>
