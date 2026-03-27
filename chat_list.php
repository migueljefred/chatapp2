<?php
require_once 'db.php';
$page_title = "Chats";
include 'includes/header.php';

$uid = $_SESSION['user_id'];

/*
   For each other user, we also fetch:
   - their last message with us (for the preview)
   - how many messages from them we haven't read yet
*/
$query = "
    SELECT
        u.id,
        u.username,
        u.avatar,
        u.status,
        (
            SELECT m.message
            FROM   messages m
            WHERE  (m.sender_id = $uid AND m.receiver_id = u.id)
                OR (m.sender_id = u.id AND m.receiver_id = $uid)
            ORDER  BY m.created_at DESC
            LIMIT  1
        ) AS last_msg,
        (
            SELECT m.created_at
            FROM   messages m
            WHERE  (m.sender_id = $uid AND m.receiver_id = u.id)
                OR (m.sender_id = u.id AND m.receiver_id = $uid)
            ORDER  BY m.created_at DESC
            LIMIT  1
        ) AS last_time,
        (
            SELECT COUNT(*)
            FROM   messages m
            WHERE  m.sender_id = u.id
              AND  m.receiver_id = $uid
              AND  m.is_read = 0
        ) AS unread
    FROM  users u
    WHERE u.id != $uid
    ORDER BY last_time DESC, u.username ASC
";

$users = $conn->query($query);
?>

<div class="page-header">
    <h1>Chats</h1>
    <p>Pick someone to message</p>
</div>

<!-- Simple search — filters the list with PHP on next page load -->
<form method="GET" action="chat_list.php">
    <div class="search-bar">
        <span></span>
        <input type="text" name="search" placeholder="Search by username..."
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    </div>
</form>

<div class="chat-list">
<?php

$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';

$found = false;

while ($user = $users->fetch_assoc()):
    // If a search term was typed, skip users who don't match
    if ($search_term !== '' && stripos($user['username'], $search_term) === false) {
        continue;
    }
    $found = true;
?>
    <a href="chat.php?user=<?php echo $user['id']; ?>"
       class="chat-item <?php echo $user['unread'] > 0 ? 'has-unread' : ''; ?>">

        <div class="avatar-wrap">
            <div class="avatar">
                <?php
                $av_path = 'uploads/avatars/' . $user['avatar'];
                if ($user['avatar'] !== 'default.png' && file_exists($av_path)):
                ?>
                    <img src="<?php echo $av_path; ?>" alt="">
                <?php else: ?>
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                <?php endif; ?>
            </div>
            <span class="status-dot <?php echo $user['status']; ?>"></span>
        </div>

        <div class="chat-info">
            <div class="name"><?php echo htmlspecialchars($user['username']); ?></div>
            <div class="preview">
                <?php
                if ($user['last_msg']) {
                    $preview = substr($user['last_msg'], 0, 42);
                    echo htmlspecialchars($preview) . (strlen($user['last_msg']) > 42 ? '…' : '');
                } else {
                    echo 'No messages yet — say hello!';
                }
                ?>
            </div>
        </div>

        <div class="chat-meta">
            <?php if ($user['last_time']): ?>
                <div class="time"><?php echo date('H:i', strtotime($user['last_time'] ?? '')); ?></div>
            <?php endif; ?>
            <?php if ($user['unread'] > 0): ?>
                <div class="unread-count"><?php echo $user['unread']; ?></div>
            <?php endif; ?>
        </div>

    </a>
<?php endwhile; ?>

<?php if (!$found): ?>
    <div class="empty-state">
        <span class="big-icon"></span>
        <p><?php echo $search_term !== '' ? 'No users match "' . htmlspecialchars($search_term) . '"' : 'No other users registered yet.'; ?></p>
    </div>
<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
