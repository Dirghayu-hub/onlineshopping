<?php
session_start();
require_once 'db.php';

function is_admin(){
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin']===true;
}

function require_admin(){
    if(!is_admin()){
        header('Location: login.php'); exit;
    }
}

function attempt_login($user, $pass){
    global $conn;
    $user = trim($user);
    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt,'s',$user);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if($row = mysqli_fetch_assoc($res)){
        if(password_verify($pass, $row['password'])){
            $_SESSION['is_admin'] = true;
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            return true;
        }
    }
    return false;
}

?>
