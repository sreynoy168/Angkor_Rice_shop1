<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit();
}

$user = $_SESSION['user_id'];

$sql = "SELECT c.*, p.name, p.price 
        FROM cart c 
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = $user";

$result = $conn->query($sql);
$total = 0;
?>

<h2>My Cart</h2>

<table border="1">
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) {
$sub = $row['price'] * $row['qty'];
$total += $sub;
?>
<tr>
<td><?=$row['name']?></td>
<td>$<?=$row['price']?></td>
<td><?=$row['qty']?></td>
<td>$<?=$sub?></td>
<td>
<a href="remove_cart.php?id=<?=$row['id']?>">Remove</a>
</td>
</tr>
<?php } ?>

</table>

<?php
// Store total for checkout
$_SESSION['cart_total'] = $total;
?>

<h3>Total: $<?=$total?></h3>

<a href="checkout.php">
<button>Proceed to Checkout</button>
</a>
