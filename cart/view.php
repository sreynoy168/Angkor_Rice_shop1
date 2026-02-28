<?php require "../config/db.php"; ?>
<h2>Your Cart</h2>
<?php
$sql = "SELECT p.name,p.price,c.qty 
        FROM cart c JOIN products p ON c.product_id=p.id
        WHERE c.user_id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

foreach($stmt as $row){
  echo $row['name']." - ".$row['qty']." x $".$row['price']."<br>";
}
