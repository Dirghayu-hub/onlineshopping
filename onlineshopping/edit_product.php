<?php
require 'db.php';
require 'auth.php';

require_admin();

$id = isset($_GET['id'])?intval($_GET['id']):0;
if($id<=0){ header('Location: admin.php'); exit; }

$res = mysqli_query($conn, "SELECT * FROM products WHERE id={$id} LIMIT 1");
$product = mysqli_fetch_assoc($res);
if(!$product){ header('Location: admin.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = esc($_POST['name']);
    $desc = esc($_POST['description']);
    $price = floatval($_POST['price']);
    $imagePath = $product['image'];

    // handle file upload with validation and resize
    if(!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $tmp = $_FILES['image']['tmp_name'];
        $orig = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','svg','webp'];
        if(!in_array($ext, $allowed)){
            $error = 'Unsupported image type.';
        } else {
            $newName = 'images/' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            if(!move_uploaded_file($tmp, $newName)){
                $error = 'Failed to move uploaded file.';
            } else {
                // if SVG, skip resizing
                if($ext !== 'svg'){
                    $maxW = 1200; $maxH = 1200;
                    $info = getimagesize($newName);
                    if($info){
                        $width = $info[0]; $height = $info[1];
                        $ratio = min($maxW / $width, $maxH / $height, 1);
                        $newW = (int)($width * $ratio);
                        $newH = (int)($height * $ratio);
                        if($newW > 0 && $newH > 0 && ($newW !== $width || $newH !== $height)){
                            $srcImg = null;
                            $mime = $info['mime'];
                            switch($mime){
                                case 'image/jpeg': $srcImg = imagecreatefromjpeg($newName); break;
                                case 'image/png': $srcImg = imagecreatefrompng($newName); break;
                                case 'image/gif': $srcImg = imagecreatefromgif($newName); break;
                                case 'image/webp': $srcImg = imagecreatefromwebp($newName); break;
                            }
                            if($srcImg){
                                $dst = imagecreatetruecolor($newW, $newH);
                                // preserve transparency for PNG/GIF/WebP
                                if(in_array($mime,['image/png','image/gif','image/webp'])){
                                    imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                                    imagealphablending($dst, false);
                                    imagesavealpha($dst, true);
                                }
                                imagecopyresampled($dst, $srcImg, 0,0,0,0, $newW, $newH, $width, $height);
                                // overwrite file with resized version (choose format based on ext)
                                switch($ext){
                                    case 'jpg': case 'jpeg': imagejpeg($dst, $newName, 85); break;
                                    case 'png': imagepng($dst, $newName); break;
                                    case 'gif': imagegif($dst, $newName); break;
                                    case 'webp': if(function_exists('imagewebp')) imagewebp($dst, $newName); else imagepng($dst, $newName); break;
                                }
                                imagedestroy($srcImg); imagedestroy($dst);
                            }
                        }
                    }
                }
                // remove old image file if it looks local
                if($product['image'] && strpos($product['image'], 'images/') === 0 && file_exists($product['image'])){
                    @unlink($product['image']);
                }
                $imagePath = $newName;
            }
        }
    }

    if(empty($error)){
        $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,'ssdsi',$name,$desc,$price,$imagePath,$id);
        mysqli_stmt_execute($stmt);
        header('Location: admin.php'); exit;
    }
}

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Product</title><link rel="stylesheet" href="styles.css"></head>
<body class="container">
  <h1>Edit Product</h1>
  <p><a href="admin.php">Back to admin</a> — <a href="logout.php">Logout</a></p>
  <?php if(!empty($error)) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Name<br><input name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></label><br>
    <label>Description<br><textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea></label><br>
    <label>Price<br><input name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required></label><br>
    <label>Current image<br>
      <div style="margin:8px 0"><img src="<?php echo htmlspecialchars($product['image']); ?>" style="max-height:120px;object-fit:cover;border-radius:6px"></div>
    </label>
    <label>Replace image<br><input type="file" name="image" accept="image/*"></label><br>
    <button class="btn" type="submit">Save changes</button>
  </form>
</body>
</html>
