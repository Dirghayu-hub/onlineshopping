<?php
session_start();
require 'db.php';

$cart = isset($_SESSION['cart'])?$_SESSION['cart']:[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = esc($_POST['name']);
    $email = esc($_POST['email']);
    $total = 0; foreach($cart as $c) $total += $c['price']*$c['qty'];
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (customer_name, customer_email, total) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, 'ssd', $name, $email, $total);
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($conn);
    foreach($cart as $c){
        $pid = $c['id']; $qty = $c['qty']; $price = $c['price'];
        $s = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($s,'iiid',$order_id,$pid,$qty,$price);
        mysqli_stmt_execute($s);
    }
    unset($_SESSION['cart']);
    header('Location: success.php?order='.$order_id);
    exit;
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Checkout</h1>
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
    <?php if(empty($cart)): ?>
      <p>Your cart is empty.</p>
      <a href="index.php">Shop</a>
    <?php else: ?>
      <h2>Order Summary</h2>
      <ul>
        <?php $total=0; foreach($cart as $c): $subtotal=$c['price']*$c['qty']; $total+=$subtotal; ?>
          <li><?php echo htmlspecialchars($c['name']); ?> x <?php echo $c['qty']; ?> — $<?php echo number_format($subtotal,2); ?></li>
        <?php endforeach; ?>
      </ul>
      <p><strong>Total: $<?php echo number_format($total,2); ?></strong></p>
      <form method="post">
        <label>Name<br><input type="text" name="name" required></label><br>
        <label>Email<br><input type="email" name="email" required></label><br>
        <button type="submit">Place Order</button>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
