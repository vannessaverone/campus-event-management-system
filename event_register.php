<?php
// event_register.php
require_once 'config.php';
session_start();

// 1. SECURITY: Block direct access
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$event_id = intval($_POST['event_id']);
$action = $_POST['action'];

// 2. HANDLE REGISTER
if ($action == 'register') {
    // Check if already registered to prevent duplicates
    $check_sql = "SELECT * FROM registrations WHERE event_id = ? AND user_id = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("ii", $event_id, $user_id);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows == 0) {
        // Insert into 'registrations' table
        $sql = "INSERT INTO registrations (event_id, user_id, booking_date) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $event_id, $user_id);
        
        if ($stmt->execute()) {
            header("Location: event_details.php?id=" . $event_id . "&msg=registered");
        } else {
            header("Location: event_details.php?id=" . $event_id . "&error=failed");
        }
    } else {
        header("Location: event_details.php?id=" . $event_id . "&error=exists");
    }

} 
// 3. HANDLE CANCEL
elseif ($action == 'cancel') {
    $sql = "DELETE FROM registrations WHERE event_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $event_id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: event_details.php?id=" . $event_id . "&msg=cancelled");
    } else {
        header("Location: event_details.php?id=" . $event_id . "&error=failed");
    }
}
exit();
?>