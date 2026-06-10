<?php 
include 'includes/header.php'; 

$slug = isset($_GET['slug']) ? $_GET['slug'] : null;
$product = getProductBySlug($conn, $slug);

if (!$product) {
    echo "<div class='container' style='padding: 100px 0; text-align: center;'><h2>Product not found</h2><a href='shop.php' class='btn' style='margin-top:20px;'>Back to Shop</a></div>";
    include 'includes/footer.php';
    exit;
}

$gallery_images = getProductImages($conn, $product['id']);
?>

<main class="section-padding">
    <div class="container">
        <div class="product-detail-flex">
            <!-- Media Section -->
            <div class="product-detail-media">
                <div class="detail-main-img" id="mainMediaContainer">
                    <img id="mainImage" src="uploads/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                </div>

                <div class="detail-thumb-grid">
                    <div class="detail-thumb active" onclick="switchMedia('uploads/products/<?php echo $product['image']; ?>', 'image')">
                        <img src="uploads/products/<?php echo $product['image']; ?>">
                    </div>
                    <?php foreach ($gallery_images as $img): ?>
                        <div class="detail-thumb" onclick="switchMedia('uploads/products/<?php echo $img['image_path']; ?>', 'image')">
                            <img src="uploads/products/<?php echo $img['image_path']; ?>">
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if ($product['video']): ?>
                        <div class="detail-thumb" onclick="switchMedia('uploads/videos/<?php echo $product['video']; ?>', 'video')" style="position: relative; background: #000;">
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white;">
                                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info Section -->
            <div class="detail-info">
                <nav class="breadcrumb">
                    <a href="index.php">Home</a> / <a href="shop.php">Shop</a> / <?php echo $product['name']; ?>
                </nav>
                
                <h1><?php echo $product['name']; ?></h1>
                
                <div class="detail-price">
                    <?php if ($product['discount_price'] > 0): ?>
                        <span class="price-new" data-base-price="<?php echo $product['discount_price']; ?>"><?php echo formatPrice($product['discount_price']); ?></span>
                        <span class="price-old" data-base-price="<?php echo $product['price']; ?>"><?php echo formatPrice($product['price']); ?></span>
                    <?php else: ?>
                        <span class="price-new" data-base-price="<?php echo $product['price']; ?>"><?php echo formatPrice($product['price']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="detail-desc">
                    <h3>Product Details</h3>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>

                <form action="cart.php" method="POST">
                    <div class="add-to-cart-group">
                        <div class="qty-input">
                            <button type="button" class="qty-btn" onclick="this.nextElementSibling.stepDown()">-</button>
                            <input type="number" name="quantity" value="1" min="1" class="qty-field">
                            <button type="button" class="qty-btn" onclick="this.previousElementSibling.stepUp()">+</button>
                        </div>
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="btn" style="flex: 1;">Add to Cart</button>
                    </div>
                </form>

                <div class="detail-features">
                    <div class="feature-item">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Genuine Premium Product</span>
                    </div>
                    <div class="feature-item">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Express Global Shipping</span>
                    </div>
                    <div class="feature-item">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Secure Checkout Verified</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function switchMedia(src, type) {
    const container = document.getElementById('mainMediaContainer');
    container.style.opacity = '0';
    
    setTimeout(() => {
        container.innerHTML = '';
        if (type === 'image') {
            const img = document.createElement('img');
            img.src = src;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';
            container.appendChild(img);
        } else {
            const video = document.createElement('video');
            video.src = src;
            video.controls = true;
            video.autoplay = true;
            video.style.width = '100%';
            video.style.height = '100%';
            video.style.objectFit = 'cover';
            container.appendChild(video);
        }
        container.style.opacity = '1';
    }, 200);

    // Update active thumb
    document.querySelectorAll('.detail-thumb').forEach(t => t.classList.remove('active'));
    event.currentTarget.classList.add('active');
}
</script>

<style>
#mainMediaContainer { transition: opacity 0.2s ease; }
.detail-thumb.active { border-color: var(--black); }
</style>

<?php include 'includes/footer.php'; ?>
