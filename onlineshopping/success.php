<?php
require 'db.php';
session_start();
$order_id = isset($_GET['order'])?intval($_GET['order']):0;
$res = mysqli_query($conn, "SELECT * FROM orders WHERE id={$order_id} LIMIT 1");
$order = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Order Success</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <header>
    <h1>Thank you</h1>
    <div style="display:flex;align-items:center;gap:18px">
      <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']===true): ?>
        <a class="cart-link" href="admin.php">Admin</a>
        <a class="cart-link" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="cart-link" href="login.php">Admin Login</a>
      <?php endif; ?>
    </div>
  </header>
  <main>
    <?php if($order): ?>
      <p>Order #<?php echo $order['id']; ?> placed. Total: $<?php echo number_format($order['total'],2); ?></p>
      <a href="index.php">Back to shop</a>
    <?php else: ?>
      <p>Order not found.</p>
    <?php endif; ?>
  </main>
</body>
</html>
