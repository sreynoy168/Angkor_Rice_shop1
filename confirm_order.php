<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$payment_method = $_POST['payment_method'];
$total = $_SESSION['cart_total'];

$proof_name = "";

// Upload payment proof
if (!empty($_FILES['payment_proof']['name'])) {
    $folder = "payments/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $proof_name = time() . "_" . $_FILES['payment_proof']['name'];
    move_uploaded_file(
        $_FILES['payment_proof']['tmp_name'],
        $folder . $proof_name
    );
}

// Save order
$sql = "INSERT INTO orders (user_id, total,  status)
        VALUES ('$user_id', '$total',  'Pending')";

$conn->query($sql);

// Clear cart
$conn->query("DELETE FROM cart WHERE user_id = $user_id");
unset($_SESSION['cart_total']);

echo "<script>
alert('Order placed successfully! Admin will confirm your payment soon.');
window.location='thankyou.php';
</script>";
?>
