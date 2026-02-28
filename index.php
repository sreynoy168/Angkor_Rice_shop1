<?php
session_start();
include "config/db.php";
$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<title>Angkor Rice Shop</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>


<?php include("header.php") ?>

<!-- <header class="hero">
<h1>Angkor Rice: From Cambodia's Heart to Your Home</h1>
</header> -->

<header class="hero">
        <div class="hero-icon"><i class="fa-solid fa-house-chimney"></i></div>
        <h1>Angkor Rice: From Cambodia's Heart to Your Home</h1>
        <p>Experience the authentic taste and pure quality of premium Cambodian grains, grown with tradition.</p>
        <a href="#shop" class="cta-btn">Shop Our Collection</a>
</header>


 <section class="features">
        <div class="feature-item">
            <i class="fa-solid fa-wheat-awn"></i>
            <h4>Authentic Heritage</h4>
            <p>Grown in the fertile fields surrounding Angkor, nurtured by generations of farmers.</p>
        </div>
        <div class="feature-item">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <h4>Premium Quality</h4>
            <p>Hand-selected grains, meticulously processed to ensure superior taste and aroma.</p>
        </div>
        <div class="feature-item">
            <i class="fa-solid fa-truck-fast"></i>
            <h4>Delivered to Your Door</h4>
            <p>Secure local delivery and reliable international shipping for your convenience.</p>
        </div>
    </section>

<section class="collection">
<h2>Discover Our Signature Collection</h2>



<!-- PRODUCTS -->

    <div class="product-grid">

    <?php while($row = $products->fetch_assoc()): ?>
        <div class="product-card">

           <img src="img/<?php echo $row['image']; ?>" 
       style="width:100%; height:180px; object-fit:cover; border-radius:10px;">


            <div class="card-content">
                <h3><?=$row['name']?></h3>
                
                <span class="price">$<?=$row['price']?> </span>

                <a href="add_to_cart.php?id=<?=$row['id']?>">
                    <button class="add-to-cart-btn">Add to Cart</button>
                </a>
            </div>

        </div>
    <?php endwhile; ?>

    </div>
    


</section>

</body>
</html>

<?php 
include('footer.php')?>
