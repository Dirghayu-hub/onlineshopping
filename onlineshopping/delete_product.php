<?php
require 'db.php';
require 'auth.php';

require_admin();

$id = isset($_GET['id'])?intval($_GET['id']):0;
if($id<=0){ header('Location: admin.php'); exit; }

// prevent deleting products referenced in orders
$res = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM order_items WHERE product_id = ?");
mysqli_stmt_bind_param($res,'i',$id);
mysqli_stmt_execute($res);
$r = mysqli_stmt_get_result($res);
$row = mysqli_fetch_assoc($r);
if($row && intval($row['c']) > 0){
    echo "Cannot delete product: it exists in orders.";
    echo "<p><a href='admin.php'>Back</a></p>";
    exit;
}

$q = mysqli_query($conn, "SELECT image FROM products WHERE id={$id} LIMIT 1");
$p = mysqli_fetch_assoc($q);
if($p && $p['image'] && strpos($p['image'],'images/')===0 && file_exists($p['image'])){
    @unlink($p['image']);
}

mysqli_query($conn, "DELETE FROM products WHERE id={$id} LIMIT 1");
header('Location: admin.php'); exit;

?>
