<?php

include 'includes/header.php';


$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>


<h1>Orders</h1>


<table>
<tr>
<th>ID</th>
<th>User</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
</tr>


<?php while($row = $orders->fetch_assoc()) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['user_id'] ?></td>
<td>$<?= $row['total'] ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php } ?>
</table>


