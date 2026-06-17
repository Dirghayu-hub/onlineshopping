<?php
require_once 'db.php';
// Simple helper to create an admin user with a hashed password.
// Use via browser or CLI. Example: visit /onlineshopping/create_admin.php

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if($username === '' || $password === ''){
        $error = 'Username and password are required.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO admins (username,password) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt,'ss',$username,$hash);
        if(mysqli_stmt_execute($stmt)){
            $success = 'Admin created. You can now login.';
        } else {
            $error = 'Failed to create admin: ' . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Create Admin</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <h1>Create Admin</h1>
  <?php if(!empty($error)) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
  <?php if(!empty($success)) echo '<p style="color:green">'.htmlspecialchars($success).'</p>'; ?>
  <form method="post">
    <label>Username<br><input name="username" required></label><br>
    <label>Password<br><input type="password" name="password" required></label><br>
    <button type="submit">Create</button>
  </form>
</body></html>
