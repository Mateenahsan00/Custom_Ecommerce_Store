<?php 
include 'includes/header.php'; 

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    die("Error retrieving product: " . $conn->error);
}

if (!$product) {
    header('Location: products.php'); exit;
}

// Handle Gallery Image Deletion
if (isset($_POST['delete_gallery_id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $img_id = (int)$_POST['delete_gallery_id'];
    
    // Get image path first to delete file
    $stmt = $conn->prepare("SELECT image_path FROM product_images WHERE id = ? AND product_id = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $img_id, $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res) {
            $file_path = '../uploads/products/' . $res['image_path'];
            if (file_exists($file_path)) unlink($file_path);
            
            $del_stmt = $conn->prepare("DELETE FROM product_images WHERE id = ?");
            $del_stmt->bind_param("i", $img_id);
            $del_stmt->execute();
            $del_stmt->close();
        }
        $stmt->close();
        header("Location: edit-product.php?id=$id&success=Image deleted"); exit;
    }
}

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $name = $_POST['name'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $discount_price = (float)($_POST['discount_price'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    if (empty($name) || empty($price)) {
        $error = "Product name and price are required.";
    } else {
        $slug = generateSlug($name);
        
        // Handle Main Image Update
        $main_image = $product['image'];
        if (!empty($_FILES['main_image']['name'])) {
            $main_image = uploadFile($_FILES['main_image'], '../uploads/products/');
        }
        
        // Handle Video Update (Optional)
        $video = $product['video'];
        if (!empty($_FILES['video']['name'])) {
            $video = uploadFile($_FILES['video'], '../uploads/videos/');
        }
        
        $stmt = $conn->prepare("UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, discount_price = ?, image = ?, video = ?, is_featured = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("isssddssii", $category_id, $name, $slug, $description, $price, $discount_price, $main_image, $video, $is_featured, $id);
            
            if ($stmt->execute()) {
                $success = "Product updated successfully!";
                // Refresh product data
                $product['name'] = $name;
                $product['category_id'] = $category_id;
                $product['description'] = $description;
                $product['price'] = $price;
                $product['discount_price'] = $discount_price;
                $product['image'] = $main_image;
                $product['video'] = $video;
                $product['is_featured'] = $is_featured;
                $stmt->close();

                // Handle New Gallery Images
                if (isset($_FILES['gallery_images'])) {
                    $total_files = count($_FILES['gallery_images']['name']);
                    for ($i = 0; $i < $total_files; $i++) {
                        if ($_FILES['gallery_images']['error'][$i] === 0) {
                            $tmp_file = [
                                'name' => $_FILES['gallery_images']['name'][$i],
                                'type' => $_FILES['gallery_images']['type'][$i],
                                'tmp_name' => $_FILES['gallery_images']['tmp_name'][$i],
                                'error' => $_FILES['gallery_images']['error'][$i],
                                'size' => $_FILES['gallery_images']['size'][$i]
                            ];
                            $img_path = uploadFile($tmp_file, '../uploads/products/');
                            if ($img_path) {
                                $stmt_img = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
                                if ($stmt_img) {
                                    $stmt_img->bind_param("is", $id, $img_path);
                                    $stmt_img->execute();
                                    $stmt_img->close();
                                }
                            }
                        }
                    }
                }
            } else {
                $error = "Database execution error: " . $stmt->error;
            }
        } else {
            $error = "Database preparation error: " . $conn->error;
        }
    }
}

$categories = getCategories($conn);
$gallery_images = getProductImages($conn, $id);
?>

<div style="margin-bottom: 25px;">
    <a href="products.php" class="admin-btn admin-btn-sm" style="background: var(--admin-gray-light); color: var(--admin-text-muted);">&larr; Back to Products</a>
</div>

<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h3 class="card-title">Edit Product: <?php echo $product['name']; ?></h3>
    </div>
    <div style="padding: 30px;">
        <?php if ($error): ?><div style="background: #fef2f2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div style="background: #f0fdf4; color: #15803d; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;"><?php echo $success; ?></div><?php endif; ?>

        <form action="edit-product.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Product Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Description</label>
                <textarea name="description" style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px; height: 120px; resize: vertical;"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Base Price ($)</label>
                    <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Discount Price ($)</label>
                    <input type="number" name="discount_price" step="0.01" value="<?php echo $product['discount_price']; ?>" style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Change Main Image</label>
                    <input type="file" name="main_image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px;">
                    <div style="margin-top: 10px;">
                        <small style="color: var(--admin-text-muted); display: block; margin-bottom: 5px;">Current image:</small>
                        <img src="../uploads/products/<?php echo $product['image']; ?>" width="80" height="80" style="border-radius: 8px; object-fit: cover; border: 1px solid var(--admin-border);">
                    </div>
                </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Product Video</label>
                    <input type="file" name="video" accept="video/*" style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px;">
                    <?php if ($product['video']): ?>
                    <div style="margin-top: 10px;">
                        <small style="color: var(--admin-text-muted);">Current video exists</small>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Add Gallery Images</label>
                    <input type="file" name="gallery_images[]" accept="image/*" multiple style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px;">
                    <small style="color: var(--admin-text-muted); display: block; margin-top: 5px;">Select multiple images for the gallery</small>
                </div>
            </div>

            <?php if (!empty($gallery_images)): ?>
            <div class="form-group" style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 12px; font-weight: 600; font-size: 14px;">Current Gallery</label>
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    <?php foreach ($gallery_images as $img): ?>
                        <div style="position: relative; width: 100px; height: 100px;">
                            <img src="../uploads/products/<?php echo $img['image_path']; ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 1px solid var(--admin-border);">
                            <form action="edit-product.php?id=<?php echo $id; ?>" method="POST" style="position: absolute; top: -8px; right: -8px;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="delete_gallery_id" value="<?php echo $img['id']; ?>">
                                <button type="submit" onclick="return confirm('Delete this gallery image?')" style="background: var(--admin-danger); color: white; border: none; border-radius: 50%; width: 24px; height: 24px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">&times;</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600;">
                    <input type="checkbox" name="is_featured" style="width: 18px; height: 18px;" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                    Feature this product on homepage
                </label>
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%; padding: 15px; justify-content: center; font-size: 16px;">Update Product</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
