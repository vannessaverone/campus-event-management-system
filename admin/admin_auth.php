<?php
session_start();

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php"); // Go back to main login
    exit;
}

// 2. Check if user is actually an ADMIN
if ($_SESSION['role'] !== 'staff') {
    // If a student tries to access admin page, send them to home
    header("Location: ../index.php"); 
    exit;
}
?>