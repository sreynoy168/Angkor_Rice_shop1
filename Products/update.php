<?php
include "../config/db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];

if($_FILES['image']['name']) {

    $filename = time() . "_" . $_FILES['image']['name'];
    $folder = $_SERVER['DOCUMENT_ROOT'] . "/Angkor_Rice_Shop/img/";
    
    move_uploaded_file($_FILES['image']['tmp_name'], $folder . $filename);

    $conn->query("UPDATE products 
                  SET name='$name', price='$price', image='$filename' 
                  WHERE id=$id");
} else {
    $conn->query("UPDATE products 
                  SET name='$name', price='$price' 
                  WHERE id=$id");
}

header("Location: admin.php");
