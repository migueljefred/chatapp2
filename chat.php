<?php
require_once 'db.php';

// We need the other user's ID from the URL
$other_id = isset($_GET['user']) ? (int)$_GET['user'] : 0;

if ($other_id === 0) {
    header("Location: chat_list.php");
    exit();
}

// This tells header.php to add the meta refresh tag
$auto_refresh = true;
$page_title   = "Chat";
include 'includes/header.php';

$uid = $_SESSION['user_id'];

// Get the other user's info
$stmt = $conn->prepare("SELECT id, username, avatar, status FROM users WHERE id = ?");
$stmt->bind_param("i", $other_id);
$stmt->execute();
$other = $stmt->get_result()->fetch_assoc();

if (!$other) {
    header("Location: chat_list.php");
    exit();
}

// -------------------------------------------------------
// Handle sending a new message (form POST)
// -------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);

    if ($message !== '') {
        // Save the message to the database
        $ins = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $ins->bind_param("iis", $uid, $other_id, $message);
        $ins->execute();

        // Create a notification for the other person
        $sender_name = $_SESSION['username'];
        $preview     = strlen($message) > 40 ? substr($message, 0, 40) . '…' : $message;
        $notif_text  = $sender_name . ' sent you: "' . $preview . '"';

        $nstmt = $conn->prepare("INSERT INTO notifications (user_id, from_user_id, content) VALUES (?, ?, ?)");
        $nstmt->bind_param("iis", $other_id, $uid, $notif_text);
        $nstmt->execute();
    }

    // Redirect back to this same page so the form isn't re-submitted on refresh
    header("Location: chat.php?user=$other_id");
    exit();
}

// -------------------------------------------------------
// Mark incoming messages from the other person as read
// -------------------------------------------------------
$conn->query("UPDATE messages SET is_read = 1
              WHERE sender_id = $other_id AND receiver_id = $uid AND is_read = 0");

// -------------------------------------------------------
// Load all messages between the two users
// -------------------------------------------------------
$msgs = $conn->query("
    SELECT sender_id, message, created_at
    FROM   messages
    WHERE  (sender_id = $uid   AND receiver_id = $other_id)
        OR (sender_id = $other_id AND receiver_id = $uid)
    ORDER  BY created_at ASC
");
?>

<div class="chat-screen">

    <!-- Top bar -->
    <div class="chat-top-bar">
        <a href="chat_list.php" class="back-btn">&#8592;</a>

        <div class="avatar-wrap">
            <div class="avatar sm">
                <?php
                $av = 'uploads/avatars/' . $other['avatar'];
                if ($other['avatar'] !== 'default.png' && file_exists($av)):
                ?>
                    <img src="<?php echo $av; ?>" alt="">
                <?php else: ?>
                    <?php echo strtoupper(substr($other['username'], 0, 1)); ?>
                <?php endif; ?>
            </div>
            <span class="status-dot <?php echo $other['status']; ?>"></span>
        </div>

        <div>
            <div class="user-name"><?php echo htmlspecialchars($other['username']); ?></div>
            <div class="user-status <?php echo $other['status']; ?>">
                <?php echo $other['status'] === 'online' ? '● Online' : '○ Offline'; ?>
            </div>
        </div>

        <span class="refresh-note"> refreshes every 3 s</span>
    </div>

    <!-- Messages -->
    <div class="messages-area" id="msgArea">
        <?php if ($msgs->num_rows === 0): ?>
            <div style="text-align:center;color:var(--text-muted);margin-top:40px;">
                No messages yet. Send the first one! 
            </div>
        <?php endif; ?>

        <?php while ($msg = $msgs->fetch_assoc()):
            $is_mine = ($msg['sender_id'] == $uid);
        ?>
            <div class="msg-row <?php echo $is_mine ? 'sent' : 'recv'; ?>">
                <div class="bubble">
                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                </div>
                <div class="msg-time">
                    <?php echo date('H:i', strtotime($msg['created_at'])); ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Send form — plain POST, no JavaScript needed -->
    <form method="POST" action="chat.php?user=<?php echo $other_id; ?>" class="send-form">
        <input type="text" name="message" placeholder="Type a message…" autocomplete="off" autofocus>
        <button type="submit">&#10148;</button>
    </form>

</div>

<!-- Scroll to bottom of messages on page load -->
<script>
var area = document.getElementById('msgArea');
if (area) { area.scrollTop = area.scrollHeight; }
</script>

<?php include 'includes/footer.php'; ?>
