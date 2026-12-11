<?php
session_start();
require_once __DIR__ . '/../config.php';

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    die("Access Denied: You must be logged in.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Get Form Data
    $event_name = $_POST['event_name'];
    $category   = $_POST['category'];
    $max        = !empty($_POST['max_participants']) ? intval($_POST['max_participants']) : 0;
    $desc       = $_POST['description'];
    $date       = $_POST['date']; 
    $time       = $_POST['time']; 
    $venue      = $_POST['venue'];
    $user_id    = $_SESSION['user_id']; 

    // 3. Set Status (Admins = OPEN, Students = PENDING)
    // Note: Make sure your DB ENUM column includes 'PENDING'
    $status = (isset($_SESSION['role']) && $_SESSION['role'] === 'staff') ? 'OPEN' : 'PENDING';
$status = (isset($_SESSION['role']) && $_SESSION['role'] === 'staff') ? 'open' : 'pending';
    // 4. Insert Query
    $sql = "INSERT INTO events (event_name, category, user_id, event_date, event_time, venue, description, max_participants, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("ssissssis", $event_name, $category, $user_id, $date, $time, $venue, $desc, $max, $status);
        
        if ($stmt->execute()) {
            // === SUCCESS REDIRECTION ===
            if (isset($_SESSION['role']) && $_SESSION['role'] === 'staff') {
                // Admin -> Dashboard
                header("Location: ../admin/index.php?msg=created");
            } else {
                // Student -> Stay on page with 'Pending' alert
                header("Location: create.php?msg=pending");
            }
            exit();
        } else {
            die("SQL Error: " . $stmt->error);
        }
    } else {
        die("Prepare Error: " . $conn->error);
    }
} else {
    header("Location: create.php");
    exit();
}
?>