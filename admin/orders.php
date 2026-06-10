<?php 
include 'includes/header.php'; 
require_once '../includes/mailer.php';

// Helper function to send status email
function sendOrderStatusEmail($conn, $order_id, $status) {
    // Fetch order details
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$order || !$order['email']) return false;

    // Fetch order items
    $stmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $currency = $order['currency'] ?? 'PKR';
    
    $status_messages = [
        'pending' => 'Your order has been received successfully.',
        'processing' => 'Your order is now being processed with full details.',
        'delivered' => 'Your order has been delivered successfully.',
        'cancelled' => 'Your order has been cancelled.'
    ];

    $subject = "Order #$order_id Status Update: " . ucfirst($status) . " - 3M STORE";
    
    $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
            <div style='text-align: center; margin-bottom: 20px;'>
                <h1 style='color: #333; margin: 0;'>3M STORE</h1>
                <p style='color: #888; text-transform: uppercase; letter-spacing: 2px; font-size: 12px;'>Order Status Update</p>
            </div>
            
            <h2 style='color: #333;'>Hello {$order['customer_name']},</h2>
            <p style='font-size: 16px; color: #555;'>" . ($status_messages[$status] ?? "Your order status has been updated to: $status") . "</p>
            
            <div style='background: #f9f9f9; padding: 20px; border-radius: 5px; margin: 20px 0;'>
                <h3 style='margin-top: 0; color: #333; border-bottom: 1px solid #ddd; padding-bottom: 10px;'>Order #$order_id Details</h3>
                <p><strong>Status:</strong> <span style='text-transform: uppercase; font-weight: bold; color: #d9534f;'>$status</span></p>
                <table style='width: 100%; border-collapse: collapse;'>
                    <thead>
                        <tr>
                            <th style='text-align: left; padding: 10px 0; border-bottom: 1px solid #eee;'>Product</th>
                            <th style='text-align: right; padding: 10px 0; border-bottom: 1px solid #eee;'>Price</th>
                        </tr>
                    </thead>
                    <tbody>";
    foreach ($items as $item) {
        $body .= "
                        <tr>
                            <td style='padding: 10px 0; border-bottom: 1px solid #eee;'>{$item['name']} (x{$item['quantity']})</td>
                            <td style='padding: 10px 0; border-bottom: 1px solid #eee; text-align: right;'>" . formatPrice($item['price'] * $item['quantity'], $currency) . "</td>
                        </tr>";
    }
    $body .= "
                    </tbody>
                    <tfoot>
                        <tr>
                            <th style='padding: 15px 0; text-align: left;'>Total Amount</th>
                            <th style='padding: 15px 0; text-align: right; color: #d9534f;'>" . formatPrice($order['total_amount'], $currency) . "</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div style='margin-bottom: 20px;'>
                <h3 style='color: #333; font-size: 16px;'>Shipping Information</h3>
                <p style='color: #666; line-height: 1.5;'>
                    {$order['customer_name']}<br>
                    {$order['address']}<br>
                    {$order['city']}, {$order['country']}<br>
                    Phone: {$order['phone']}
                </p>
            </div>

            <div style='text-align: center; color: #888; font-size: 12px; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;'>
                <p>&copy; " . date('Y') . " 3M STORE. All rights reserved.</p>
            </div>
        </div>
    ";

    return sendEmail($order['email'], $subject, $body);
}

// Status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && isset($_POST['id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $order_id = intval($_POST['id']);
    $new_status = $_POST['update_status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $new_status, $order_id);
        if ($stmt->execute()) {
            // Trigger status email
            sendOrderStatusEmail($conn, $order_id, $new_status);
        }
        $stmt->close();
    }
    header('Location: orders.php'); exit;
}

// Delete order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: orders.php'); exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Orders</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td>
                        <strong><?php echo $order['customer_name']; ?></strong><br>
                        <small style="color: var(--admin-text-muted);"><?php echo $order['email']; ?></small>
                    </td>
                    <td><strong><?php echo formatPrice($order['total_amount'], $order['currency']); ?></strong></td>
                    <td><span class="badge badge-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td>
                        <div style="display: flex; gap: 5px; align-items: center;">
                            <button class="admin-btn admin-btn-primary admin-btn-sm" onclick="viewOrder(<?php echo htmlspecialchars(json_encode($order)); ?>)">Details</button>
                            
                            <form action="orders.php" method="POST" style="margin: 0;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                                <select name="update_status" class="admin-btn admin-btn-sm" style="border: 1px solid var(--admin-border);" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </form>

                            <form action="orders.php" method="POST" onsubmit="return confirm('Delete this order?')" style="margin: 0;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="delete_id" value="<?php echo $order['id']; ?>">
                                <button type="submit" class="admin-btn admin-btn-sm" style="background: var(--admin-danger); color: white; border: none; cursor: pointer;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="orderModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; width: 100%; max-width: 800px; border-radius: 12px; overflow: hidden; max-height: 90vh; display: flex; flex-direction: column;">
        <div class="card-header">
            <h3 class="card-title">Order Details <span id="modalOrderId"></span></h3>
            <button onclick="closeOrderModal()" style="border: none; background: none; cursor: pointer; font-size: 24px;">&times;</button>
        </div>
        <div style="padding: 25px; overflow-y: auto;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div>
                    <h4 style="margin-bottom: 15px; font-size: 14px; text-transform: uppercase; color: var(--admin-text-muted);">Customer Information</h4>
                    <p><strong>Name:</strong> <span id="custName"></span></p>
                    <p><strong>Email:</strong> <span id="custEmail"></span></p>
                    <p><strong>Phone:</strong> <span id="custPhone"></span></p>
                </div>
                <div>
                    <h4 style="margin-bottom: 15px; font-size: 14px; text-transform: uppercase; color: var(--admin-text-muted);">Shipping Address</h4>
                    <p id="custAddress" style="line-height: 1.6;"></p>
                    <p><strong>Country:</strong> <span id="custCountry"></span></p>
                </div>
            </div>
            <hr style="margin: 25px 0; border: none; border-top: 1px solid var(--admin-border);">
            <div>
                <h4 style="margin-bottom: 15px; font-size: 14px; text-transform: uppercase; color: var(--admin-text-muted);">Order Summary</h4>
                <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: 700;">
                    <span>Total Amount:</span>
                    <span id="modalTotal" style="color: var(--admin-primary);"></span>
                </div>
            </div>
        </div>
        <div style="padding: 20px; border-top: 1px solid var(--admin-border); text-align: right;">
            <button class="admin-btn admin-btn-primary" onclick="closeOrderModal()">Close</button>
        </div>
    </div>
</div>

<script>
function viewOrder(order) {
    document.getElementById('modalOrderId').textContent = '#' + order.id;
    document.getElementById('custName').textContent = order.customer_name;
    document.getElementById('custEmail').textContent = order.email;
    document.getElementById('custPhone').textContent = order.phone;
    
    const addr = [
        order.street_number,
        order.address,
        order.city,
        order.province_state,
        order.postal_code
    ].filter(Boolean).join(', ');
    
    document.getElementById('custAddress').textContent = addr;
    document.getElementById('custCountry').textContent = order.country;
    
    // Simple JS formatting for the modal
    const currency = order.currency || 'PKR';
    const total = parseFloat(order.total_amount);
    
    // We'll use a simple approach for the modal display
    const symbols = {
        'PKR': 'Rs.', 'USD': '$', 'EUR': '€', 'GBP': '£',
        'AED': 'AED ', 'SAR': 'SR ', 'INR': '₹', 'CAD': 'C$', 'AUD': 'A$'
    };
    const symbol = symbols[currency] || (currency + ' ');
    document.getElementById('modalTotal').textContent = symbol + total.toLocaleString(undefined, {
        minimumFractionDigits: currency === 'PKR' ? 0 : 2,
        maximumFractionDigits: currency === 'PKR' ? 0 : 2
    });
    
    document.getElementById('orderModal').style.display = 'flex';
}
function closeOrderModal() {
    document.getElementById('orderModal').style.display = 'none';
}
</script>

<?php include 'includes/footer.php'; ?>
