<?php 
include 'includes/header.php'; 

// Handle Clear Visitors
if (isset($_POST['clear_visitors'])) {
    if (verifyCsrfToken($_POST['csrf_token'])) {
        $conn->query("TRUNCATE TABLE visitors");
        echo "<script>alert('Visitor history cleared!'); window.location.href='visitors.php';</script>";
    }
}

// Fetch Visitors
$visitors_res = $conn->query("SELECT * FROM visitors ORDER BY visit_date DESC, created_at DESC LIMIT 100");
$visitors = $visitors_res ? $visitors_res->fetch_all(MYSQLI_ASSOC) : [];

// Stats
$total_res = $conn->query("SELECT COUNT(*) FROM visitors");
$total_visitors = $total_res ? $total_res->fetch_row()[0] : 0;

$today_res = $conn->query("SELECT COUNT(*) FROM visitors WHERE visit_date = CURDATE()");
$today = $today_res ? $today_res->fetch_row()[0] : 0;

$this_week_res = $conn->query("SELECT COUNT(*) FROM visitors WHERE visit_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
$this_week = $this_week_res ? $this_week_res->fetch_row()[0] : 0;
?>

<div class="admin-header-flex" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h2 class="admin-page-title" style="margin: 0;">Visitor Tracking</h2>
    <form method="POST" onsubmit="return confirm('Are you sure you want to clear all visitor history?');">
        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
        <button type="submit" name="clear_visitors" class="btn" style="background: #d9534f; color: #fff;">Clear Visitors</button>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-label">Total Unique Visits</span>
        <span class="stat-value"><?php echo $total_visitors; ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Today</span>
        <span class="stat-value"><?php echo $today; ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Last 7 Days</span>
        <span class="stat-value"><?php echo $this_week; ?></span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Visitors</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>IP Address</th>
                    <th>Date</th>
                    <th>First Visit</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visitors as $v): ?>
                <tr>
                    <td><code><?php echo $v['ip_address']; ?></code></td>
                    <td><?php echo date('M d, Y', strtotime($v['visit_date'])); ?></td>
                    <td><?php echo date('H:i:s', strtotime($v['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
