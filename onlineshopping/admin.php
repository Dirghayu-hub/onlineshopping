<?php
require 'db.php';
require 'auth.php';

require_admin();

// Handle adding a new product (still allows manual image path)
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='add'){
    $name = esc($_POST['name']);
    $desc = esc($_POST['description']);
    $price = floatval($_POST['price']);
    $image = esc($_POST['image']);
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name,description,price,image) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt,'ssds',$name,$desc,$price,$image);
    mysqli_stmt_execute($stmt);
    header('Location: admin.php'); exit;
}

$res = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
$products = [];
while($r = mysqli_fetch_assoc($res)) $products[] = $r;
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="styles.css"></head>
<body class="container">
  <h1>Admin - Products</h1>
  <p><a href="logout.php">Logout</a></p>

  <section style="margin-top:20px;display:flex;gap:24px;align-items:flex-start">
    <div style="flex:1;min-width:320px">
      <h2>Add Product</h2>
      <form method="post">
        <input type="hidden" name="action" value="add">
        <label>Name<br><input name="name" required></label><br>
        <label>Description<br><textarea name="description"></textarea></label><br>
        <label>Price<br><input name="price" required></label><br>
        <label>Image path<br><input name="image" placeholder="images/example.svg"></label><br>
        <button class="btn" type="submit">Add</button>
      </form>
    </div>

    <div style="flex:2">
      <h2>Existing products</h2>
      <p><a href="admin_orders.php">View Orders</a></p>
      <table class="cart-table">
        <tr><th>Image</th><th>Name</th><th>Price</th><th>Created</th><th></th></tr>
        <?php foreach($products as $p): ?>
          <tr>
            <td style="width:90px"><img src="<?php echo htmlspecialchars($p['image']); ?>" style="height:48px;object-fit:cover;border-radius:6px"></td>
            <td><?php echo htmlspecialchars($p['name']); ?><div class="muted"><?php echo htmlspecialchars($p['description']); ?></div></td>
            <td>$<?php echo number_format($p['price'],2); ?></td>
            <td><?php echo $p['created_at']; ?></td>
            <td>
              <a href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
              &nbsp;|&nbsp;
              <a href="delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete this product?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </section>
</body>
</html>
