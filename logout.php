<?php
require_once 'db.php';

// Mark user as offline before ending the session
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $conn->query("UPDATE users SET status = 'offline' WHERE id = $uid");
}

// Destroy the session and redirect to login
session_destroy();
header("Location: index.php");
exit();
?>
