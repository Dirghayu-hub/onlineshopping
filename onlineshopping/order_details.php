<?php
require 'db.php';
require 'auth.php';

require_admin();

$id = isset($_GET['id'])?intval($_GET['id']):0;
if($id<=0){ header('Location: admin_orders.php'); exit; }

$res = mysqli_query($conn, "SELECT * FROM orders WHERE id={$id} LIMIT 1");
$order = mysqli_fetch_assoc($res);
if(!$order){ header('Location: admin_orders.php'); exit; }

$itemsRes = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id={$id}");
$items = [];
while($r = mysqli_fetch_assoc($itemsRes)) $items[] = $r;
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Order #<?php echo $order['id']; ?></title><link rel="stylesheet" href="styles.css"></head>
<body class="container">
  <h1>Order #<?php echo $order['id']; ?></h1>
  <p><a href="admin_orders.php">Back to orders</a> — <a href="logout.php">Logout</a></p>
  <div>
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
    <p><strong>Total:</strong> $<?php echo number_format($order['total'],2); ?></p>
    <p><strong>Placed:</strong> <?php echo $order['created_at']; ?></p>
  </div>
  <h2>Items</h2>
  <table class="cart-table">
    <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
    <?php foreach($items as $it): ?>
      <tr>
        <td><?php echo htmlspecialchars($it['name'] ?: 'Deleted product'); ?></td>
        <td>$<?php echo number_format($it['price'],2); ?></td>
        <td><?php echo $it['quantity']; ?></td>
        <td>$<?php echo number_format($it['price']*$it['quantity'],2); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
