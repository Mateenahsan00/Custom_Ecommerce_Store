<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

if (!isAdminLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Fetch Stats
$stats = [];

$total_orders_res = $conn->query("SELECT COUNT(*) FROM orders");
$stats['total_orders'] = $total_orders_res ? (int)$total_orders_res->fetch_row()[0] : 0;

$total_revenue_res = $conn->query("SELECT SUM(total_amount) FROM orders");
$stats['total_revenue'] = $total_revenue_res ? (float)$total_revenue_res->fetch_row()[0] : 0;

$total_products_res = $conn->query("SELECT COUNT(*) FROM products");
$stats['total_products'] = $total_products_res ? (int)$total_products_res->fetch_row()[0] : 0;

$total_messages_res = $conn->query("SELECT COUNT(*) FROM contact_messages");
$stats['total_messages'] = $total_messages_res ? (int)$total_messages_res->fetch_row()[0] : 0;

$total_subscribers_res = $conn->query("SELECT COUNT(*) FROM subscribers");
$stats['total_subscribers'] = $total_subscribers_res ? (int)$total_subscribers_res->fetch_row()[0] : 0;

$today_visitors_res = $conn->query("SELECT COUNT(*) FROM visitors WHERE visit_date = CURDATE()");
$stats['today_visitors'] = $today_visitors_res ? (int)$today_visitors_res->fetch_row()[0] : 0;

// Format revenue for display
$stats['total_revenue_formatted'] = formatPrice($stats['total_revenue']);

echo json_encode($stats);
