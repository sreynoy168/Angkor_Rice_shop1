<?php
session_start();
include 'config/db.php';

// Get products from database
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop Rice - Angkor Rice Shop</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --primary-green: #1b3022;
    --accent-brown: #543d31;
    --gold: #b58e58;
    --light-bg: #f8f9f8;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background-color: white;
    color: #333;
}

/* NAV */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 8%;
    background: white;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.logo {
    display: flex;
    align-items: center;
    font-weight: bold;
    color: var(--primary-green);
    font-size: 20px;
}

.logo i {
    margin-right: 10px;
    color: var(--gold);
    font-size: 24px;
}

.nav-links {
    display: flex;
    gap: 20px;
    list-style: none;
}

.nav-links a {
    text-decoration: none;
    color: #333;
    font-size: 14px;
    font-weight: 500;
}

.nav-icons {
    display: flex;
    gap: 15px;
    align-items: center;
}

.login-btn {
    background: var(--accent-brown);
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
}

/* HEADER */
.shop-header {
    background-color: var(--primary-green);
    color: white;
    padding: 60px 20px;
    text-align: center;
}

.shop-header h1 {
    font-size: 36px;
    margin-bottom: 10px;
}

/* GRID */
.shop-container {
    padding: 50px 8%;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
}

.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: 0.3s;
    border: 1px solid #eee;
}

.product-card:hover {
    transform: translateY(-8px);
}

.product-img {
    height: 200px;
    background: #f3f3f3;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-img img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
}

.card-content {
    padding: 20px;
    text-align: center;
}

.card-content h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.price {
    display: block;
    font-size: 20px;
    font-weight: bold;
    color: var(--primary-green);
    margin-bottom: 15px;
}

.add-to-cart-btn {
    background-color: var(--accent-brown);
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.add-to-cart-btn:hover {
    background-color: #3e2d24;
}
</style>
</head>

<body>

<!-- NAV -->
<?php include("header.php")?>
<!-- HEADER -->
<header class="shop-header">
    <h1>Our Rice Collection</h1>
    <p>Premium Quality Grains from the Heart of Cambodia</p>
</header>

<!-- PRODUCTS -->
<section class="shop-container">
    <div class="product-grid">

    <?php while($row = $result->fetch_assoc()): ?>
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
<?php include("footer.php") ?>