
<?php
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // IMAGE UPLOAD
    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

     $folder = "img/";
   // $folder = $_SERVER['DOCUMENT_ROOT'] . "/Angkor_Rice_Shop/img/";


    // Create folder if not exists
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    move_uploaded_file($tmpName, $folder . $imageName);

    // INSERT INTO DATABASE
    $sql = "INSERT INTO products (name, description, price, image)
            VALUES ('$name', '$description', '$price', '$imageName')";

    if ($conn->query($sql)) {
        echo "<script>
                alert('Product added successfully!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<body>

<div class="container">

  <form action="create.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id">

    <input type="text" name="name" placeholder="Product Name" required>
    
    <textarea name="description" placeholder="Description" required></textarea>
    
    <input type="number" name="price" step="0.01" placeholder="Price" required>
    
    <input type="file" name="image" required>

    <button type="submit">Add Product</button>

</form>

   </div>

    
</body>
</html>