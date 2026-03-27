<?php
require_once 'db.php';
$page_title = "Notifications";
include 'includes/header.php';

$uid = $_SESSION['user_id'];

// Mark all notifications as read when the user opens this page
$conn->query("UPDATE notifications SET is_read = 1 WHERE user_id = $uid");

// Fetch the last 50 notifications
$notifs = $conn->query("
    SELECT n.content, n.created_at, u.username AS from_user
    FROM   notifications n
    JOIN   users u ON u.id = n.from_user_id
    WHERE  n.user_id = $uid
    ORDER  BY n.created_at DESC
    LIMIT  50
");
?>

<div class="page-header">
    <h1>Notifications</h1>
    <p>Recent alerts for your account</p>
</div>

<div class="notif-list">
    <?php if ($notifs->num_rows === 0): ?>
        <div class="empty-state">
            <span class="big-icon"></span>
            <p>No notifications yet.</p>
        </div>
    <?php else: ?>
        <?php while ($n = $notifs->fetch_assoc()): ?>
            <div class="notif-item">
                <div class="icon"></div>
                <div class="body">
                    <p><?php echo htmlspecialchars($n['content']); ?></p>
                    <div class="when">
                        <?php echo date('M j, Y \a\t H:i', strtotime($n['created_at'])); ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
