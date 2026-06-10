<?php 
include 'includes/header.php'; 

$error = '';
$success = '';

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
        
        // Handle Main Image Upload
        $main_image = uploadFile($_FILES['main_image'], '../uploads/products/');
        
        // Handle Video Upload (Optional)
        $video = null;
        if (!empty($_FILES['video']['name'])) {
            $video = uploadFile($_FILES['video'], '../uploads/videos/');
        }
        
        if ($main_image) {
            $stmt = $conn->prepare("INSERT INTO products (category_id, name, slug, description, price, discount_price, image, video, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("isssddssi", $category_id, $name, $slug, $description, $price, $discount_price, $main_image, $video, $is_featured);
                
                if ($stmt->execute()) {
                    $product_id = $conn->insert_id;
                    $stmt->close();
                    
                    // Gallery Images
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
                                        $stmt_img->bind_param("is", $product_id, $img_path);
                                        $stmt_img->execute();
                                        $stmt_img->close();
                                    }
                                }
                            }
                        }
                    }
                    $success = "Product added successfully!";
                } else {
                    $error = "Database execution error: " . $stmt->error;
                }
            } else {
                $error = "Database preparation error: " . $conn->error;
            }
        } else {
            $error = "Failed to upload main image.";
        }
    }
}

$categories = getCategories($conn);
?>

<div style="margin-bottom: 25px;">
    <a href="products.php" class="admin-btn admin-btn-sm" style="background: var(--admin-gray-light); color: var(--admin-text-muted);">&larr; Back to Products</a>
</div>

<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h3 class="card-title">Add New Product</h3>
    </div>
    <div style="padding: 30px;">
        <?php if ($error): ?><div style="background: #fef2f2; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div style="background: #f0fdf4; color: #15803d; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;"><?php echo $success; ?></div><?php endif; ?>

        <form action="add-product.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Product Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;" placeholder="e.g. iPhone 15 Pro Max">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Category</label>
                    <select name="category_id" required style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Description</label>
                <textarea name="description" style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px; height: 120px; resize: vertical;" placeholder="Enter product details..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Base Price ($)</label>
                    <input type="number" name="price" step="0.01" required style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;" placeholder="0.00">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Discount Price ($) <small style="color: var(--admin-text-muted); font-weight: 400;">(Optional)</small></label>
                    <input type="number" name="discount_price" step="0.01" style="width: 100%; padding: 12px; border: 1px solid var(--admin-border); border-radius: 8px;" placeholder="0.00">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Main Image</label>
                    <input type="file" name="main_image" accept="image/*" required style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Gallery Images <small style="color: var(--admin-text-muted); font-weight: 400;">(Multiple)</small></label>
                    <input type="file" name="gallery_images[]" accept="image/*" multiple style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px;">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600;">
                    <input type="checkbox" name="is_featured" style="width: 18px; height: 18px;">
                    Feature this product on homepage
                </label>
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="width: 100%; padding: 15px; justify-content: center; font-size: 16px;">Save Product</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
