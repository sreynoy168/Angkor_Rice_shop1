
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="style.css">


  <nav>
  <div class="logo">
    <i class="fa-solid fa-wheat-awn"></i> ANGKOR RICE
  </div>

  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="shop.php">Shop Rice</a></li>
    <li><a href="ourstory.php">Our Story</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>

  <div class="nav-icons">
    <a href="cart/view.php">
      <i class="fa-solid fa-cart-shopping"></i>
    </a>

    <?php if(isset($_SESSION['user'])): ?>
      <a href="auth/logout.php" class="login-btn">Logout</a>
    <?php else: ?>
      <a href="auth/login.php" class="login-btn">Login / Register</a>
    <?php endif; ?>
  </div>
</nav>















    