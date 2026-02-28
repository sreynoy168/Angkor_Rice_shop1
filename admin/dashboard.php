<?php
include 'includes/header.php';


$product_count = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc();
$order_count = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc();
?>


<h1>Admin Dashboard</h1>


<div style="display:grid; grid-template-columns: repeat(2,1fr); gap:20px;">
<div class="card">
<h2>📦 Products</h2>
<p>Total: <?= $product_count['total'] ?></p>
</div>


<div class="card">
<h2>🛒 Orders</h2>
<p>Total: <?= $order_count['total'] ?></p>
</div>
</div>


