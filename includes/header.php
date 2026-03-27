<?php
// If the user is not logged in, send them to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Mark this user as online
$uid = $_SESSION['user_id'];
$conn->query("UPDATE users SET status = 'online' WHERE id = $uid");

// Count unread notifications for the badge
$result      = $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE user_id = $uid AND is_read = 0");
$notif_count = $result->fetch_assoc()['total'];

// Figure out which page is active so we can highlight the right nav link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' — Chattr' : 'Chattr'; ?></title>

    <?php
    // Only the chat screen gets the auto-refresh meta tag
    if (isset($auto_refresh)):
    ?>
    <meta http-equiv="refresh" content="3">
    <?php endif; ?>

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app-wrapper">

    <!-- Sidebar navigation -->
    <nav class="sidebar">
        <div class="sidebar-logo">
            <span></span>
            <span class="logo-text">ChatAPP</span>
        </div>

        <div class="nav-links">
            <a href="chat_list.php" class="nav-item <?php echo $current_page === 'chat_list.php' ? 'active' : ''; ?>">
                <span></span> <span>Chats</span>
            </a>

            <a href="notifications.php" class="nav-item <?php echo $current_page === 'notifications.php' ? 'active' : ''; ?>">
                <span></span> <span>Alerts</span>
                <?php if ($notif_count > 0): ?>
                    <span class="badge"><?php echo $notif_count; ?></span>
                <?php endif; ?>
            </a>

            <a href="profile.php" class="nav-item <?php echo $current_page === 'profile.php' ? 'active' : ''; ?>">
                <span></span> <span>Profile</span>
            </a>
        </div>

        <div class="sidebar-bottom">
            <a href="logout.php" class="nav-item logout-btn">
                <span></span> <span>Logout</span>
            </a>
        </div>
    </nav>

    <!-- Page content goes here -->
    <main class="main-content">
