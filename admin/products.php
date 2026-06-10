<?php 
include 'includes/header.php'; 

// Delete Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $delete_id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: products.php'); exit;
}

$result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Product Catalog</h3>
        <a href="add-product.php" class="admin-btn admin-btn-primary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Product
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Base Price</th>
                    <th>Discount Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <img src="../uploads/products/<?php echo $product['image']; ?>" width="45" height="45" style="border-radius: 8px; object-fit: cover; border: 1px solid var(--admin-border);">
                            <div>
                                <strong style="display: block;"><?php echo $product['name']; ?></strong>
                                <small style="color: var(--admin-text-muted);">ID: #<?php echo $product['id']; ?></small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge" style="background: var(--admin-gray-light); color: var(--admin-text-main);"><?php echo $product['category_name']; ?></span></td>
                    <td><strong><?php echo formatPrice($product['price']); ?></strong></td>
                    <td>
                        <?php if ($product['discount_price'] > 0): ?>
                        <strong style="color: var(--admin-success);"><?php echo formatPrice($product['discount_price']); ?></strong>
                        <?php else: ?>
                        <span style="color: var(--admin-text-muted);">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="admin-btn admin-btn-sm" style="background: var(--admin-gray-light); border: 1px solid var(--admin-border);">Edit</a>
                            <form action="products.php" method="POST" onsubmit="return confirm('Delete this product?')" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="delete_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="admin-btn admin-btn-sm" style="background: var(--admin-danger); color: white; border: none; cursor: pointer;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--admin-text-muted);">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
