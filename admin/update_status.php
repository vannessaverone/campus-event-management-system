<?php
// admin/update_status.php
require_once '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. SECURITY CHECK: Allow both 'staff' and 'admin' roles
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    die("Access Denied: You do not have permission to perform this action.");
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    
    $event_id = intval($_GET['id']);
    $status_input = $_GET['status']; 

    // 2. MAPPING & VALIDATION
    // Your DB uses uppercase ENUM: 'APPROVED', 'REJECTED'
    $status_map = [
        'approved' => 'APPROVED',
        'rejected' => 'REJECTED'
    ];

    if (!array_key_exists($status_input, $status_map)) {
        // Redirecting to index.php because you don't have dashboard.php
        header("Location: index.php?error=invalid_status");
        exit();
    }

    $final_status = $status_map[$status_input];

    // 3. UPDATE DATABASE
    $sql = "UPDATE events SET status = ? WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("si", $final_status, $event_id);

        if ($stmt->execute()) {
            // SUCCESS: Redirect back to index.php
            header("Location: index.php?msg=" . strtolower($final_status));
            exit();
        } else {
            echo "Database Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "SQL Error: " . $conn->error;
    }
} else {
    // Fallback redirect to index.php
    header("Location: index.php");
    exit();
}
?>