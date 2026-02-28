<?php
session_start();
$user = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact - Angkor Rice Shop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --bs-primary-green: #224229;
    --bs-cta-brown: #5c4033;
}
.bg-primary-green { background: var(--bs-primary-green) }
.btn-cta-brown {
    background: var(--bs-cta-brown);
    color: white;
    padding: 12px 25px;
    border-radius: 8px;
    border: none;
}
</style>
</head>

<body>

<!-- NAV -->
<nav>
    <div class="logo"><i class="fa-solid fa-wheat-awn"></i> ANGKOR RICE</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="shop.php">Shop Rice</a></li>
        <li><a href="ourstory.php">Our Story</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
    <div class="nav-icons">
        <?php if($user): ?>
            <span>Hello, <?=htmlspecialchars($user)?></span>
            <a href="auth/logout.php" class="login-btn">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="login-btn">Login / Register</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO -->
<section class="bg-primary-green text-white text-center py-5">
    <h1>Contact Us</h1>
    <p>We're here to help with orders and enquiries</p>
</section>

<!-- FORM -->
<section class="container py-5">
<div class="row">
<div class="col-md-7">

<form action="send_message.php" method="POST">
    <h4>Send Message</h4>
    <input class="form-control mb-3" type="text" name="name" placeholder="Full Name" required>
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="text" name="subject" placeholder="Subject" required>
    <textarea class="form-control mb-3" name="message" rows="5" placeholder="Your Message" required></textarea>

    <button class="btn-cta-brown">Send Message</button>
</form>

</div>

<div class="col-md-5">
    <h4>Our Info</h4>
    <p><i class="fa-solid fa-envelope"></i> hello@angkorriceshop.com</p>
    <p><i class="fa-solid fa-phone"></i> +855 23 555 1234</p>
    <p><i class="fa-solid fa-location-dot"></i> Phnom Penh, Cambodia</p>
</div>
</div>
</section>

<!-- <footer>
    <p style="text-align:center;padding:20px;color:white;background:#224229;">
        &copy; 2024 Angkor Rice Shop
    </p>
</footer> -->

</body>
</html>
<?php include("footer.php") ?>