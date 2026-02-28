<?php
session_start();
$user = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Story - Angkor Rice Shop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<body>

<!-- NAVBAR -->
 <?php include("header.php")?>

<!-- HERO -->
<section class="bg-primary-green text-white py-5 text-center">
    <h1 class="display-4 fw-bold">The Story of Angkor Rice</h1>
    <p class="opacity-75">
        Cultivating tradition, preserving flavor, and delivering Cambodia’s heart to your table.
    </p>
</section>

<!-- CONTENT -->
<section class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="https://placehold.co/800x600/2a9d8f/ffffff?text=Cambodian+Rice+Farmer"
                 class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
            <h3>Born of Ancient Earth and Water</h3>
            <p>
                Our journey begins in the fertile plains near Angkor Wat. We partner with local farmers
                using traditional sustainable farming methods passed down for generations.
            </p>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container text-center">
        <h3>From Paddy to Plate</h3>
        <p>
            Every batch is carefully inspected to ensure premium aroma, grain quality, and freshness.
        </p>
        <a href="shop_rice.php" class="btn-cta-brown">Browse Our Rice Collection</a>
    </div>
</section>

<!-- <footer>
    <p style="text-align:center;padding:20px;color:white;background:#224229;">
        &copy; 2024 Angkor Rice Shop
    </p>

    name: admin_khmer
    password: dadymommy
</footer> -->

</body>
</html>
<?php include("footer.php") ?>