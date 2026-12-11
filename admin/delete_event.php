<?php
session_start();
require_once '../config.php';

// Security check
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // 1. Clear registrations for this event first
    $conn->query("DELETE FROM registrations WHERE event_id = $id");
    
    // 2. Delete the event
    if ($conn->query("DELETE FROM events WHERE event_id = $id")) {
        header("Location: ../index.php?msg=deleted");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
