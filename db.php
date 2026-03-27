<?php
// Start the session so we can track who is logged in
session_start();

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'chatapp');

// Stop the page if the connection fails
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
