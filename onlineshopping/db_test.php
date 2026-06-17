<?php
require 'db.php';
echo "Testing DB connection...\n";
if($conn){
    echo "Connected to MySQL.\n";
    $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM products");
    if($res){
        $r = mysqli_fetch_assoc($res);
        echo "Products in DB: " . intval($r['c']) . "\n";
    } else {
        echo "Query failed: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "No connection.\n";
}

?>
