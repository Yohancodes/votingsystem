<?php
$conn = mysqli_connect("localhost", "root", "", "voting_system");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>