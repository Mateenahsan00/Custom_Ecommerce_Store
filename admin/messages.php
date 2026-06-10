<?php 
include 'includes/header.php'; 

// Delete Message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }
    $id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: messages.php'); exit;
}

// Fetch Messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Contact Messages</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $m): ?>
                <tr>
                    <td><?php echo date('M d, H:i', strtotime($m['created_at'])); ?></td>
                    <td><strong><?php echo $m['name']; ?></strong></td>
                    <td><?php echo $m['email']; ?></td>
                    <td><?php echo $m['subject']; ?></td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <button class="admin-btn admin-btn-primary admin-btn-sm" onclick="viewMessage(<?php echo htmlspecialchars(json_encode($m)); ?>)">View</button>
                            <form action="messages.php" method="POST" onsubmit="return confirm('Delete this message?')" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="delete_id" value="<?php echo $m['id']; ?>">
                                <button type="submit" class="admin-btn admin-btn-sm" style="background: var(--admin-danger); color: white; border: none; cursor: pointer;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?>
                <tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--admin-text-muted);">No messages found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Message Modal -->
<div id="messageModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; width: 100%; max-width: 600px; border-radius: 12px; overflow: hidden;">
        <div class="card-header">
            <h3 class="card-title" id="modalSubject">Message Detail</h3>
            <button onclick="closeModal()" style="border: none; background: none; cursor: pointer; font-size: 20px;">&times;</button>
        </div>
        <div style="padding: 25px;">
            <div style="margin-bottom: 20px;">
                <p style="font-size: 12px; text-transform: uppercase; color: var(--admin-text-muted); font-weight: 700;">From</p>
                <p id="modalFrom" style="font-weight: 600;"></p>
            </div>
            <div>
                <p style="font-size: 12px; text-transform: uppercase; color: var(--admin-text-muted); font-weight: 700;">Message</p>
                <p id="modalBody" style="white-space: pre-wrap; margin-top: 10px; line-height: 1.6;"></p>
            </div>
        </div>
        <div style="padding: 20px; border-top: 1px solid var(--admin-border); text-align: right;">
            <button class="admin-btn admin-btn-primary" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script>
function viewMessage(msg) {
    document.getElementById('modalSubject').textContent = msg.subject;
    document.getElementById('modalFrom').textContent = `${msg.name} (${msg.email})`;
    document.getElementById('modalBody').textContent = msg.message;
    document.getElementById('messageModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}
</script>

<?php include 'includes/footer.php'; ?>
