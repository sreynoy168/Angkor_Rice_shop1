<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Angkor Rice</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial; margin:0; background:#f4f6f9 }
.sidebar { width:220px; background:#1b3022; height:100vh; position:fixed; color:white }
.sidebar a { display:block; padding:15px; color:white; text-decoration:none }
.sidebar a:hover { background:#2d4b3a }
.main { margin-left:220px; padding:20px }
.card { background:white; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1) }
button { padding:8px 15px; border:none; background:#543d31; color:white; border-radius:5px; cursor:pointer }
button:hover { background:#3e2d24 }
input, select { padding:8px; width:100%; margin-bottom:10px }
table { width:100%; border-collapse:collapse }
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left }
img { border-radius:5px }
</style>
</head>
<body>


<div class="sidebar">
<h2 style="padding:15px">🌾 Admin</h2>
<a href="dashboard.php"><i class="fa fa-chart-line"></i> Dashboard</a>
<a href="products.php"><i class="fa fa-box"></i> Products</a>
<a href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a>
<a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
</div>


<div class="main"></div>
