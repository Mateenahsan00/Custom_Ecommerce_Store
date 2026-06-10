<?php 
require_once 'config/db.php';
require_once 'includes/functions.php';

$cart_items = getCartItems($conn);
$total = getCartTotal($conn);

if (empty($cart_items)) {
    header('Location: shop.php'); exit;
}

$success = false;
$order_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);
    $street = sanitize($conn, $_POST['street']);
    $city = sanitize($conn, $_POST['city']);
    $state = sanitize($conn, $_POST['state']);
    $zip = sanitize($conn, $_POST['zip']);
    $country = sanitize($conn, $_POST['country']);
    
    $full_address = "$street, $city, $state, $zip, $country";
    
    if ($name && $phone && $street && $city && $country) {
        $currency = $_SESSION['currency'] ?? 'PKR';
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO orders (customer_name, email, phone, address, street_number, city, province_state, postal_code, country, total_amount, currency) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Order Preparation Error: " . $conn->error);
            }
            $stmt->bind_param("sssssssssds", $name, $email, $phone, $full_address, $street, $city, $state, $zip, $country, $total, $currency);
            $stmt->execute();
            $order_id = $conn->insert_id;
            $stmt->close();
            
            $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            if (!$stmtItem) {
                throw new Exception("Order Items Preparation Error: " . $conn->error);
            }
            foreach ($cart_items as $item) {
                $stmtItem->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['effective_price']);
                $stmtItem->execute();
            }
            $stmtItem->close();
            
            $conn->commit();
            
            // Send Order Confirmation Emails
            require_once 'includes/mailer.php';
            $admin_email = "devolper.expert@gmail.com";
            
            // 1. Email to Customer
            if ($email) {
                $subject_cust = "Order Confirmation #$order_id - 3M STORE";
                $body_cust = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                        <div style='text-align: center; margin-bottom: 20px;'>
                            <h1 style='color: #333; margin: 0;'>3M STORE</h1>
                            <p style='color: #888; text-transform: uppercase; letter-spacing: 2px; font-size: 12px;'>Order Confirmation</p>
                        </div>
                        <h2 style='color: #333;'>Thank you for your order!</h2>
                        <p>Hi <strong>$name</strong>, your order #<strong>$order_id</strong> has been successfully placed. We are processing it and will notify you soon.</p>
                        
                        <div style='background: #f9f9f9; padding: 20px; border-radius: 5px; margin: 20px 0;'>
                            <h3 style='margin-top: 0; color: #333; border-bottom: 1px solid #ddd; padding-bottom: 10px;'>Order Summary</h3>
                            <table style='width: 100%; border-collapse: collapse;'>";
                foreach ($cart_items as $item) {
                    $body_cust .= "
                                <tr>
                                    <td style='padding: 10px 0; border-bottom: 1px solid #eee;'>{$item['name']} (x{$item['quantity']})</td>
                                    <td style='padding: 10px 0; border-bottom: 1px solid #eee; text-align: right;'>" . formatPrice($item['effective_price'] * $item['quantity'], $currency) . "</td>
                                </tr>";
                }
                $body_cust .= "
                                <tr>
                                    <td style='padding: 15px 0; font-weight: bold;'>Total Amount</td>
                                    <td style='padding: 15px 0; font-weight: bold; text-align: right; color: #d9534f;'>" . formatPrice($total, $currency) . "</td>
                                </tr>
                            </table>
                        </div>

                        <div style='margin-bottom: 20px;'>
                            <h3 style='color: #333; font-size: 16px;'>Shipping Details</h3>
                            <p style='color: #666; line-height: 1.5;'>
                                $name<br>
                                $full_address<br>
                                Phone: $phone
                            </p>
                        </div>

                        <div style='text-align: center; color: #888; font-size: 12px; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;'>
                            <p>Payment Method: Cash on Delivery (COD)</p>
                            <p>&copy; " . date('Y') . " 3M STORE. All rights reserved.</p>
                        </div>
                    </div>
                ";
                sendEmail($email, $subject_cust, $body_cust);
            }

            // 2. Email to Admin
            $subject_admin = "NEW ORDER RECEIVED #$order_id - 3M STORE";
            $body_admin = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                    <h2 style='color: #d9534f; border-bottom: 2px solid #eee; padding-bottom: 10px;'>New Order Alert</h2>
                    <p><strong>Order ID:</strong> #$order_id</p>
                    <p><strong>Customer Name:</strong> $name</p>
                    <p><strong>Customer Email:</strong> $email</p>
                    <p><strong>Customer Phone:</strong> $phone</p>
                    <p><strong>Shipping Address:</strong> $full_address</p>
                    
                    <h3 style='margin-top: 20px; color: #333;'>Ordered Items:</h3>
                    <table style='width: 100%; border-collapse: collapse;'>
                        <thead>
                            <tr style='background: #f2f2f2;'>
                                <th style='padding: 10px; text-align: left; border: 1px solid #ddd;'>Product</th>
                                <th style='padding: 10px; text-align: center; border: 1px solid #ddd;'>Qty</th>
                                <th style='padding: 10px; text-align: right; border: 1px solid #ddd;'>Price</th>
                            </tr>
                        </thead>
                        <tbody>";
            foreach ($cart_items as $item) {
                $body_admin .= "
                            <tr>
                                <td style='padding: 10px; border: 1px solid #ddd;'>{$item['name']}</td>
                                <td style='padding: 10px; text-align: center; border: 1px solid #ddd;'>{$item['quantity']}</td>
                                <td style='padding: 10px; text-align: right; border: 1px solid #ddd;'>" . formatPrice($item['effective_price'], $currency) . "</td>
                            </tr>";
            }
            $body_admin .= "
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan='2' style='padding: 10px; text-align: right; border: 1px solid #ddd;'>Grand Total:</th>
                                <th style='padding: 10px; text-align: right; border: 1px solid #ddd; color: #d9534f;'>" . formatPrice($total, $currency) . "</th>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <div style='margin-top: 30px; text-align: center;'>
                        <a href='" . SITE_URL . "/admin/orders.php' style='background: #333; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>View Order in Admin Panel</a>
                    </div>
                </div>
            ";
            sendEmail($admin_email, $subject_admin, $body_admin);

            $_SESSION['cart'] = [];
            $success = true;
        } catch (Exception $e) {
            $conn->rollback();
            $error = "System error: " . $e->getMessage();
        }
    } else {
        $error = "Please provide all required fields.";
    }
}

include 'includes/header.php';
?>

<main class="section-padding">
    <div class="container">
        <?php if ($success): ?>
            <div style="text-align: center; padding: 100px 0;">
                <div style="width: 80px; height: 80px; border: 2px solid var(--black); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h1 class="section-title">Order Confirmed</h1>
                <p style="color: var(--gray-mid); margin-bottom: 40px; text-transform: uppercase; letter-spacing: 1px;">Thank you. Order #<?php echo $order_id; ?> is being prepared.</p>
                <a href="index.php" class="btn btn-outline">Back to Gallery</a>
            </div>
        <?php else: ?>
            <h1 class="section-title" style="text-align: left; margin-bottom: 40px;">Secure Checkout</h1>
            <div class="cart-detail-grid">
                <div class="checkout-form-side">
                    <form action="checkout.php" method="POST" class="minimal-form">
                        <?php if (isset($error)): ?><div class="form-error"><?php echo $error; ?></div><?php endif; ?>
                        
                        <div class="form-section">
                            <h3 class="form-section-title">Contact Information</h3>
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="name" required placeholder="John Doe">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" placeholder="john@example.com">
                                </div>
                                <div class="form-group">
                                    <label>Mobile Phone *</label>
                                    <input type="tel" name="phone" required placeholder="+1 234 567 890">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3 class="form-section-title">Shipping Address</h3>
                            <div class="form-group">
                                <label>Street Address / House No. *</label>
                                <input type="text" name="street" required placeholder="123 Main St, Apt 4">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>City *</label>
                                    <input type="text" name="city" required placeholder="New York">
                                </div>
                                <div class="form-group">
                                    <label>Province / State</label>
                                    <input type="text" name="state" placeholder="NY">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Postal Code</label>
                                    <input type="text" name="zip" placeholder="10001">
                                </div>
                                <div class="form-group">
                                    <label>Country *</label>
                                    <select name="country" required>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="USA">USA</option>
                                        <option value="UK">UK</option>
                                        <option value="Canada">Canada</option>
                                        <option value="UAE">UAE</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-notices">
                            <div class="notice-item-sm">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Free Delivery Worldwide</span>
                            </div>
                            <div class="notice-item-sm">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Cash on Delivery Available</span>
                            </div>
                        </div>

                        <button type="submit" class="btn full-width" style="margin-top: 30px; padding: 20px;">Place Order</button>
                    </form>
                </div>

                <div class="checkout-summary-side">
                    <div style="border: 1px solid var(--border); padding: 30px;">
                        <h3 style="text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px; font-size: 16px;">Items</h3>
                        <?php foreach ($cart_items as $item): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <span style="color: var(--gray-mid);"><?php echo $item['name']; ?> <small>x <?php echo $item['quantity']; ?></small></span>
                            <span style="font-weight: 700;"><?php echo formatPrice($item['subtotal']); ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                        <div style="border-top: 1px solid var(--border); margin-top: 25px; padding-top: 25px; display: flex; justify-content: space-between; font-weight: 800; font-size: 18px; text-transform: uppercase;">
                            <span>Total</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
.minimal-form { display: grid; gap: 40px; }
.form-section { display: grid; gap: 20px; }
.form-section-title { font-size: 14px; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; border-bottom: 1px solid var(--border); padding-bottom: 10px; margin-bottom: 10px; }
.form-group { display: grid; gap: 8px; }
.form-group label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; color: var(--gray-dark); }
.form-group input, .form-group textarea, .form-group select { padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; background: var(--white); outline: none; transition: var(--transition); }
.form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--black); box-shadow: 0 0 0 4px rgba(0,0,0,0.05); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.form-error { padding: 15px; background: #ff4d4d; color: #fff; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; border-radius: 8px; }

.checkout-notices { display: grid; gap: 10px; margin-top: 20px; }
.notice-item-sm { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: var(--gray-dark); }
.notice-item-sm svg { color: #4ade80; }

@media (max-width: 768px) {
    .form-row { grid-template-columns: 1fr; }
    .cart-detail-grid { gap: 40px; }
    .checkout-summary-side { order: -1; }
}
</style>

<?php include 'includes/footer.php'; ?>
