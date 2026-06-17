<?php
require_once 'db.php';

// Seed ~25 sample products. Safe to run multiple times: it inserts only new names.
$items = [
    ['Classic White T-Shirt','Comfortable cotton t-shirt',19.99,'images/tshirt.svg'],
    ['Blue Jeans','Stylish denim jeans',49.99,'images/jeans.svg'],
    ['Sneakers','Running shoes',69.99,'images/sneakers.svg'],
    ['Black Hoodie','Warm cotton hoodie',39.99,'images/tshirt.svg'],
    ['Baseball Cap','Adjustable cap',14.99,'images/tshirt.svg'],
    ['Sunglasses','UV protection shades',24.99,'images/tshirt.svg'],
    ['Leather Belt','Genuine leather belt',29.99,'images/tshirt.svg'],
    ['Chinos','Slim fit chinos',44.99,'images/jeans.svg'],
    ['Dress Shirt','Formal shirt',34.99,'images/tshirt.svg'],
    ['Wool Coat','Warm winter coat',129.99,'images/tshirt.svg'],
    ['Casual Shorts','Summer shorts',22.99,'images/tshirt.svg'],
    ['Sports Socks','Pack of 3 socks',9.99,'images/tshirt.svg'],
    ['Running Shoes','Lightweight shoes',79.99,'images/sneakers.svg'],
    ['Backpack','Daily carry backpack',59.99,'images/tshirt.svg'],
    ['Water Bottle','Stainless steel bottle',17.50,'images/tshirt.svg'],
    ['Wireless Earbuds','Bluetooth earbuds',89.99,'images/tshirt.svg'],
    ['Fitness Tracker','Activity watch',99.99,'images/tshirt.svg'],
    ['Yoga Mat','Non-slip mat',25.00,'images/tshirt.svg'],
    ['Travel Pillow','Comfort neck pillow',12.99,'images/tshirt.svg'],
    ['Beanie','Warm knit beanie',12.50,'images/tshirt.svg'],
    ['Flip Flops','Beach sandals',9.50,'images/tshirt.svg'],
    ['Cargo Pants','Utility pants',54.99,'images/jeans.svg'],
    ['Blazer','Smart casual blazer',119.99,'images/tshirt.svg'],
    ['Formal Shoes','Leather formal shoes',129.99,'images/sneakers.svg'],
    ['Laptop Sleeve','Protective sleeve',19.99,'images/tshirt.svg']
];

foreach($items as $it){
    list($name,$desc,$price,$img) = $it;
    // skip existing product with same name
    $stmt = mysqli_prepare($conn, "SELECT id FROM products WHERE name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt,'s',$name);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if(mysqli_fetch_assoc($res)) continue;

    $ins = mysqli_prepare($conn, "INSERT INTO products (name, description, price, image) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($ins,'ssds',$name,$desc,$price,$img);
    mysqli_stmt_execute($ins);
}

echo "Seeding complete.\n";
?>
