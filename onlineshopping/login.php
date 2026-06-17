<?php
require 'auth.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  if(attempt_login($u,$p)){
    header('Location: admin.php'); exit;
  } else {
    $error = 'Invalid credentials';
  }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <h1>Admin Login</h1>
  <?php if(!empty($error)) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post">
    <label>Username<br><input name="username" required></label><br>
    <label>Password<br><input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
  <p><a href="index.php">&larr; Back to index</a></p>
</body></html>
