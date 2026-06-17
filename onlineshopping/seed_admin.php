<?php
require_once 'db.php';

// Creates a default admin user if no admins exist.
// WARNING: After creating the initial admin, delete this file or protect it.

$default_user = 'admin';
$default_pass = 'Admin@123';

$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM admins");
$row = mysqli_fetch_assoc($res);
if($row && intval($row['c']) > 0){
    echo "Admins already exist. No action taken.";
    exit;
}

$hash = password_hash($default_pass, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO admins (username,password) VALUES (?,?)");
mysqli_stmt_bind_param($stmt,'ss',$default_user,$hash);
if(mysqli_stmt_execute($stmt)){
    echo "Admin created:\nUsername: {$default_user}\nPassword: {$default_pass}\n";
    echo "Please login at /onlineshopping/login.php and change the password immediately.\n";
} else {
    echo "Failed to create admin: " . mysqli_error($conn);
}

?>
