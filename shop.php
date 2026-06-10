<?php 
include 'includes/header.php'; 

$category_slug = isset($_GET['category']) ? $_GET['category'] : null;
$products = getProductsByCategory($conn, $category_slug);
$categories = getCategories($conn);
?>

<main class="section-padding">
    <div class="container">
        <div class="shop-header">
            <h1 class="shop-title">
                <?php echo $category_slug ? ucfirst(str_replace('-', ' ', $category_slug)) : 'The Collection'; ?>
            </h1>
            
            <div class="shop-filter-bar">
                <a href="shop.php" class="filter-btn <?php echo !$category_slug ? 'active' : ''; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                <a href="shop.php?category=<?php echo $cat['slug']; ?>" class="filter-btn <?php echo $category_slug === $cat['slug'] ? 'active' : ''; ?>">
                    <?php echo $cat['name']; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="product-grid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>No pieces found in this category.</p>
                    <a href="shop.php" class="btn btn-outline">View All</a>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="product.php?slug=<?php echo $product['slug']; ?>" class="product-image">
                        <img src="uploads/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" loading="lazy">
                    </a>
                    <div class="product-info">
                        <a href="product.php?slug=<?php echo $product['slug']; ?>" class="product-name"><?php echo $product['name']; ?></a>
                        <div class="price-flex">
                            <?php if ($product['discount_price'] > 0): ?>
                                <span class="price-new" data-base-price="<?php echo $product['discount_price']; ?>"><?php echo formatPrice($product['discount_price']); ?></span>
                                <span class="price-old" data-base-price="<?php echo $product['price']; ?>"><?php echo formatPrice($product['price']); ?></span>
                            <?php else: ?>
                                <span class="price-new" data-base-price="<?php echo $product['price']; ?>"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <button type="submit" class="btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
