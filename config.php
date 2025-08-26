<?php
$conn = new mysqli("localhost", "root", "", "ecommerce_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ✅ Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
