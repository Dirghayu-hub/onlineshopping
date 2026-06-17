<?php
session_start();
require 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = intval($_POST['id']);
    $qty = max(1,intval($_POST['qty']));
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id={$id} LIMIT 1");
    if($product = mysqli_fetch_assoc($res)){
        if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = ['id'=>$product['id'],'name'=>$product['name'],'price'=>$product['price'],'qty'=>$qty];
        }
    }
    // If AJAX request, return JSON with new cart count
    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);
    if($isAjax){
        $count = isset($_SESSION['cart'])?array_sum(array_column($_SESSION['cart'],'qty')):0;
        header('Content-Type: application/json');
        echo json_encode(['success'=>true,'count'=>$count]);
        exit;
    }
}
header('Location: index.php');
exit;
