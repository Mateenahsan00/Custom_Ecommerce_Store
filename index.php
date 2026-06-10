<?php 
include 'includes/header.php'; 
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg hero-bg-image"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <span class="hero-subtitle">Premium Electronics</span>
            <h1>Future of Sound <br>& Vision</h1>
            <p>Experience the next generation of audio and display technology. Curated for those who demand excellence.</p>
            <div class="hero-btns">
                <a href="shop.php" class="btn">Shop Collection</a>
                <a href="shop.php?category=electronics" class="btn btn-outline">Explore Tech</a>
            </div>
        </div>
    </section>

    <!-- Global Notices -->
    <div class="global-notices">
        <div class="container">
            <div class="notice-grid">
                <div class="notice-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Free Delivery Worldwide</span>
                </div>
                <div class="notice-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Cash on Delivery Available</span>
                </div>
                <div class="notice-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Ships to All Countries</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <section class="section-padding" id="categories" style="background: var(--white);">
        <div class="container">
            <h2 class="section-title">Shop By Category</h2>
            <div class="category-grid">
                <?php 
                $categories = getCategories($conn);
                foreach ($categories as $cat): 
                ?>
                <a href="shop.php?category=<?php echo $cat['slug']; ?>" class="category-card">
                    <div class="category-content">
                        <h3><?php echo $cat['name']; ?></h3>
                        <span class="btn-link">Explore Now</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section-padding" style="border-top: 1px solid var(--border);">
        <div class="container">
            <h2 class="section-title">New Arrivals</h2>
            <div class="product-grid">
                <?php 
                $featured = getFeaturedProducts($conn);
                foreach ($featured as $product): 
                ?>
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
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
