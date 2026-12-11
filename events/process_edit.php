<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $event_id = intval($_POST['event_id']);
    
    $name = $_POST['event_name'];
    $cat = $_POST['category'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];
    $max = intval($_POST['max_participants']);

    // Security: Ensure the user actually owns this event before updating
    $stmt = $conn->prepare("UPDATE events SET event_name=?, category=?, description=?, event_date=?, event_time=?, venue=?, max_participants=? WHERE event_id=? AND created_by=?");
    $stmt->bind_param("ssssssiii", $name, $cat, $desc, $date, $time, $venue, $max, $event_id, $user_id);

    if ($stmt->execute()) {
        header("Location: ../user/my_registrations.php?success=updated");
    } else {
        echo "Error updating event: " . $conn->error;
    }
    $stmt->close();
}
?>