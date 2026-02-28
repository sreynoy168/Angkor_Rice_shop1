
<?php
include "config.php";

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $img = $_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], "../images/".$img);

    $conn->query("INSERT INTO products(name,price,image) VALUES('$name','$price','$img')");
    header("Location: products.php");
}
?>

<h2>Add Product</h2>
<form method="POST" enctype="multipart/form-data">
<input name="name" placeholder="Name" required><br><br>
<input name="price" placeholder="Price" required><br><br>
<input type="file" name="image" required><br><br>
<button name="save">Save</button>
</form>
