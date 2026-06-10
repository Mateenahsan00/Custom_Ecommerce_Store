<?php 
include 'includes/header.php'; 

// Fetch Stats
$total_orders_res = $conn->query("SELECT COUNT(*) FROM orders");
$total_orders = $total_orders_res ? $total_orders_res->fetch_row()[0] : 0;

$total_revenue_res = $conn->query("SELECT SUM(total_amount) FROM orders");
$total_revenue = $total_revenue_res ? $total_revenue_res->fetch_row()[0] : 0;

$total_products_res = $conn->query("SELECT COUNT(*) FROM products");
$total_products = $total_products_res ? $total_products_res->fetch_row()[0] : 0;

$total_messages_res = $conn->query("SELECT COUNT(*) FROM contact_messages");
$total_messages = $total_messages_res ? $total_messages_res->fetch_row()[0] : 0;

$total_subscribers_res = $conn->query("SELECT COUNT(*) FROM subscribers");
$total_subscribers = $total_subscribers_res ? $total_subscribers_res->fetch_row()[0] : 0;

$today_visitors_res = $conn->query("SELECT COUNT(*) FROM visitors WHERE visit_date = CURDATE()");
$today_visitors = $today_visitors_res ? $today_visitors_res->fetch_row()[0] : 0;

$total_visitors_res = $conn->query("SELECT COUNT(*) FROM visitors");
$total_visitors = $total_visitors_res ? $total_visitors_res->fetch_row()[0] : 0;

// Recent Orders
$recent_orders_res = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
$recent_orders = $recent_orders_res ? $recent_orders_res->fetch_all(MYSQLI_ASSOC) : [];

// Chart Data (Last 7 Days)
$visitor_data_res = $conn->query("SELECT visit_date, COUNT(*) as count FROM visitors WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY visit_date ORDER BY visit_date ASC");
$visitor_data = $visitor_data_res ? $visitor_data_res->fetch_all(MYSQLI_ASSOC) : [];

$order_data_res = $conn->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY DATE(created_at) ASC");
$order_data = $order_data_res ? $order_data_res->fetch_all(MYSQLI_ASSOC) : [];

$labels = [];
$visitor_counts = [];
$order_counts = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('M d', strtotime($date));
    
    $v_count = 0;
    foreach ($visitor_data as $v) if ($v['visit_date'] == $date) $v_count = $v['count'];
    $visitor_counts[] = $v_count;
    
    $o_count = 0;
    foreach ($order_data as $o) if ($o['date'] == $date) $o_count = $o['count'];
    $order_counts[] = $o_count;
}
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></div>
        <span class="stat-label">Today's Visitors</span>
        <span class="stat-value" id="stat-visitors"><?php echo $today_visitors; ?></span>
        <small style="color: var(--admin-text-muted); display: block; margin-top: 5px;">Total: <?php echo $total_visitors; ?></small>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: var(--admin-success);"><svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg></div>
        <span class="stat-label">Total Orders</span>
        <span class="stat-value" id="stat-orders"><?php echo $total_orders; ?></span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: var(--admin-warning);"><svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <span class="stat-label">Total Revenue</span>
        <span class="stat-value" id="stat-revenue"><?php echo formatPrice($total_revenue ?: 0); ?></span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: var(--admin-secondary);"><svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>
        <span class="stat-label">Total Products</span>
        <span class="stat-value" id="stat-products"><?php echo $total_products; ?></span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: #8b5cf6;"><svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg></div>
        <span class="stat-label">Messages</span>
        <span class="stat-value" id="stat-messages"><?php echo $total_messages; ?></span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: #ec4899;"><svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
        <span class="stat-label">Subscribers</span>
        <span class="stat-value" id="stat-subscribers"><?php echo $total_subscribers; ?></span>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Weekly Performance</h3></div>
        <div style="padding: 20px;"><canvas id="performanceChart" height="100"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Recent Orders</h3></div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                        <td><span class="badge badge-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function refreshStats() {
    try {
        const response = await fetch('api/stats.php');
        const data = await response.json();
        if (data.error) return;
        
        document.getElementById('stat-orders').textContent = data.total_orders;
        document.getElementById('stat-revenue').textContent = data.total_revenue_formatted;
        document.getElementById('stat-products').textContent = data.total_products;
        document.getElementById('stat-messages').textContent = data.total_messages;
        document.getElementById('stat-subscribers').textContent = data.total_subscribers;
        document.getElementById('stat-visitors').textContent = data.today_visitors;
    } catch (error) {
        console.error('Error refreshing stats:', error);
    }
}

// Refresh stats every 30 seconds
setInterval(refreshStats, 30000);

const ctx = document.getElementById('performanceChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Visitors',
            data: <?php echo json_encode($visitor_counts); ?>,
            borderColor: '#4361ee',
            backgroundColor: 'rgba(67, 97, 238, 0.1)',
            fill: true,
            tension: 0.4
        }, {
            label: 'Orders',
            data: <?php echo json_encode($order_counts); ?>,
            borderColor: '#4ade80',
            backgroundColor: 'rgba(74, 222, 128, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
