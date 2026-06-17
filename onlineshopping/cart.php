<?php
session_start();
require 'db.php';

if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

if (isset($_POST['update']) && isset($_POST['qty']) && is_array($_POST['qty'])) {
    foreach ($_POST['qty'] as $id => $q) {
        $id = intval($id);
        $q = max(0, intval($q));
        if ($q <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['qty'] = $q;
        }
    }
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cart</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Your Cart</h1>
    <div style="display:flex;align-items:center;gap:18px">
      <a href="index.php">Continue shopping</a>
      <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
        <a class="cart-link" href="admin.php">Admin</a>
        <a class="cart-link" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="cart-link" href="login.php">Admin Login</a>
      <?php endif; ?>
    </div>
  </header>
  <main>
    <?php if (empty($cart)): ?>
      <p>Your cart is empty.</p>
    <?php else: ?>
      <form method="post">
      <table class="cart-table">
        <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
        <?php $total = 0; foreach ($cart as $id => $item): $subtotal = $item['price'] * $item['qty']; $total += $subtotal; ?>
          <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td>$<?php echo number_format($item['price'], 2); ?></td>
            <td><input type="number" name="qty[<?php echo intval($id); ?>]" value="<?php echo intval($item['qty']); ?>" min="0"></td>
            <td>$<?php echo number_format($subtotal, 2); ?></td>
            <td><a href="cart.php?action=remove&id=<?php echo intval($id); ?>">Remove</a></td>
          </tr>
        <?php endforeach; ?>
        <tr><td colspan="3">Total</td><td>$<?php echo number_format($total, 2); ?></td><td></td></tr>
      </table>
      <div class="cart-actions">
        <button type="submit" name="update">Update cart</button>
        <a class="checkout" href="checkout.php">Proceed to checkout</a>
      </div>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
