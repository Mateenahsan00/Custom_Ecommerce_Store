<?php 
include 'includes/header.php'; 

// Delete Subscriber
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM subscribers WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: subscribers.php'); exit;
}

// Fetch Subscribers
$result = $conn->query("SELECT * FROM subscribers ORDER BY created_at DESC");
$subscribers = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Newsletter Subscribers</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Subscribed On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subscribers as $s): ?>
                <tr>
                    <td><strong><?php echo $s['email']; ?></strong></td>
                    <td><?php echo date('M d, Y H:i', strtotime($s['created_at'])); ?></td>
                    <td>
                        <form action="subscribers.php" method="POST" onsubmit="return confirm('Delete this subscriber?')" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                            <input type="hidden" name="delete_id" value="<?php echo $s['id']; ?>">
                            <button type="submit" class="admin-btn admin-btn-sm" style="background: var(--admin-danger); color: white; border: none; cursor: pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($subscribers)): ?>
                <tr><td colspan="3" style="text-align: center; padding: 40px; color: var(--admin-text-muted);">No subscribers yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
