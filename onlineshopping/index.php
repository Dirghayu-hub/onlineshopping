<?php
require 'db.php';
session_start();

$q = '';
if(isset($_GET['q'])){
    $q = trim($_GET['q']);
    $q_esc = esc('%'.$q.'%');
    $res = mysqli_query($conn, "SELECT * FROM products WHERE name LIKE '{$q_esc}' OR description LIKE '{$q_esc}' ORDER BY created_at DESC");
} else {
    $res = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
}
$products = [];
while($row = mysqli_fetch_assoc($res)) $products[] = $row;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Online Shopping</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Online Shop</h1>
    <div style="display:flex;align-items:center;gap:18px">
      <form method="get" action="index.php" style="display:flex;gap:8px;align-items:center">
        <input name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search products..." style="padding:8px;border-radius:8px;border:none;min-width:180px">
        <button class="btn" type="submit">Search</button>
      </form>
    <a class="cart-link" href="cart.php">Cart (<span id="cart-count"><?php echo isset($_SESSION['cart'])?array_sum(array_column($_SESSION['cart'],'qty')):0; ?></span>)</a>
    <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']===true): ?>
      <a class="cart-link" href="admin.php">Admin</a>
      <a class="cart-link" href="logout.php">Logout</a>
    <?php else: ?>
      <a class="cart-link" href="login.php">Admin Login</a>
    <?php endif; ?>
    </div>
  </header>
  <main class="container">
    <?php if($q !== ''): ?>
      <p class="muted">Search results for "<?php echo htmlspecialchars($q); ?>" — <?php echo count($products); ?> products found.</p>
    <?php endif; ?>
    <div class="products">
      <?php foreach($products as $p): ?>
        <div class="product">
          <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="">
          <h3><?php echo htmlspecialchars($p['name']); ?></h3>
          <p><?php echo htmlspecialchars($p['description']); ?></p>
          <div class="price">$<?php echo number_format($p['price'],2); ?></div>
          <form method="post" action="add_to_cart.php">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            <input type="number" name="qty" value="1" min="1">
            <button type="submit">Add to cart</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
  <script src="script.js"></script>
</body>
</html>
