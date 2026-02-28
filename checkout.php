<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location='login.php';</script>";
    exit();
}

$total = $_SESSION['cart_total'];
?>

<h2>Checkout</h2>

<h3>Total Amount: $<?=$total?></h3>

<form action="confirm_order.php" method="POST" enctype="multipart/form-data">

    <label>Select Payment Method:</label><br>
    <select name="payment_method" required>
        <option value="ABA Pay">ABA Pay</option>
        <option value="Wing">Wing</option>
        <option value="Cash On Delivery">Cash On Delivery</option>
    </select><br><br>

    <label>Upload Payment Screenshot (If Online Pay):</label><br>
    <input type="file" name="payment_proof"><br><br>

    <img src="images/aba_qr.png" width="200">
    <p>Scan to Pay</p>

    <button type="submit">Confirm Order</button>
</form>
