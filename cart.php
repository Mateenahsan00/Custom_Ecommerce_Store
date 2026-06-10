<?php 
require_once 'config/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = (int)($_POST['product_id'] ?? 0);
    
    if ($action === 'add' && $product_id > 0) {
        $qty = (int)($_POST['quantity'] ?? 1);
        addToCart($product_id, $qty);
        header('Location: cart.php'); exit;
    }
    
    if ($action === 'remove' && $product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
        header('Location: cart.php'); exit;
    }

    if ($action === 'update' && $product_id > 0) {
        $qty = (int)$_POST['quantity'];
        if ($qty <= 0) unset($_SESSION['cart'][$product_id]);
        else $_SESSION['cart'][$product_id] = $qty;
        header('Location: cart.php'); exit;
    }
}

include 'includes/header.php';
$cart_items = getCartItems($conn);
$total = getCartTotal($conn);
?>

<main class="section-padding">
    <div class="container">
        <h1 class="section-title" style="text-align: left; margin-bottom: 40px;">Shopping Bag</h1>
        
        <?php if (empty($cart_items)): ?>
            <div style="text-align: center; padding: 100px 0;">
                <p style="text-transform: uppercase; letter-spacing: 2px; color: var(--gray-mid); margin-bottom: 30px;">Your bag is currently empty.</p>
                <a href="shop.php" class="btn">Explore Collection</a>
            </div>
        <?php else: ?>
            <div class="cart-detail-grid">
                <div class="cart-items-list">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        <div class="cart-item-info">
                            <a href="product.php?slug=<?php echo $item['slug']; ?>" class="cart-item-name"><?php echo $item['name']; ?></a>
                            <p class="cart-item-price"><?php echo formatPrice($item['effective_price']); ?></p>
                            
                            <div class="cart-item-actions">
                                <div class="qty-input" style="height: 35px;">
                                    <form action="cart.php" method="POST" style="display: contents;">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" name="quantity" value="<?php echo $item['quantity'] - 1; ?>" class="qty-btn">-</button>
                                        <span class="qty-field" style="line-height: 35px; border: none;"><?php echo $item['quantity']; ?></span>
                                        <button type="submit" name="quantity" value="<?php echo $item['quantity'] + 1; ?>" class="qty-btn">+</button>
                                    </form>
                                </div>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="remove-btn">Remove</button>
                                </form>
                            </div>
                        </div>
                        <div class="cart-item-subtotal">
                            <?php echo formatPrice($item['subtotal']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3 style="text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px;">Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span style="font-size: 11px;">Calculated at checkout</span>
                    </div>
                    <div class="summary-row total-row">
                        <span>Total</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                    <a href="checkout.php" class="btn full-width" style="margin-top: 30px;">Proceed to Checkout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
.cart-detail-grid { display: grid; grid-template-columns: 1fr; gap: 50px; }
@media (min-width: 992px) { .cart-detail-grid { grid-template-columns: 2fr 1fr; } }

.cart-item { display: grid; grid-template-columns: 80px 1fr auto; gap: 20px; padding: 25px 0; border-bottom: 1px solid var(--border); align-items: start; }
.cart-item-img { background: var(--gray-light); aspect-ratio: 1/1; }
.cart-item-img img { width: 100%; height: 100%; object-fit: cover; }
.cart-item-name { font-weight: 700; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; display: block; margin-bottom: 5px; }
.cart-item-price { color: var(--gray-mid); font-size: 13px; margin-bottom: 15px; }
.cart-item-actions { display: flex; align-items: center; gap: 20px; }
.remove-btn { background: none; border: none; text-decoration: underline; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; color: var(--gray-mid); }
.cart-item-subtotal { font-weight: 800; font-size: 15px; }

.cart-summary { background: var(--gray-light); padding: 40px; }
.summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
.total-row { border-top: 1px solid var(--border); margin-top: 20px; padding-top: 20px; font-weight: 800; font-size: 18px; }

@media (max-width: 576px) {
    .cart-item { grid-template-columns: 80px 1fr; }
    .cart-item-subtotal { grid-column: 2; text-align: left; margin-top: 10px; }
}
</style>

<?php include 'includes/footer.php'; ?>
