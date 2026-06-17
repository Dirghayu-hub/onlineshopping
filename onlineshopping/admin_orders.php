<?php
require 'db.php';
require 'auth.php';

require_admin();

$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
$orders = [];
while($r = mysqli_fetch_assoc($res)) $orders[] = $r;
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Orders</title><link rel="stylesheet" href="styles.css"></head>
<body class="container">
  <h1>Orders</h1>
  <p><a href="admin.php">Back to admin</a> — <a href="logout.php">Logout</a></p>
  <table class="cart-table">
    <tr><th>Order #</th><th>Customer</th><th>Email</th><th>Total</th><th>Created</th><th></th></tr>
    <?php foreach($orders as $o): ?>
      <tr>
        <td>#<?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($o['customer_email']); ?></td>
        <td>$<?php echo number_format($o['total'],2); ?></td>
        <td><?php echo $o['created_at']; ?></td>
        <td><a href="order_details.php?id=<?php echo $o['id']; ?>">View</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
