<?php 
include 'header.php'; 
// Ensure this file exists, or change to: if(!isset($_SESSION['role']) || $_SESSION['role']!='admin') header("Location: ../login.php");
require_once 'admin_check.php';

// 1. Check ID
if (!isset($_GET['id'])) {
    echo "<script>window.location.href='events.php';</script>";
    exit;
}
$event_id = intval($_GET['id']); // Secure integer conversion

// 2. Fetch Event Name
$event_sql = "SELECT event_name FROM events WHERE event_id = $event_id";
$event_res = $conn->query($event_sql);
$event_name = ($event_res && $event_res->num_rows > 0) ? $event_res->fetch_assoc()['event_name'] : "Unknown Event";

// 3. Fetch Participants
// === FIXED: Changed 'JOIN users' to 'JOIN user' ===
// Also changed 'created_at' to 'booking_date' if your registration table uses 'booking_date'
$sql = "SELECT u.username, u.email, r.booking_date 
        FROM registrations r
        JOIN user u ON r.user_id = u.id
        WHERE r.event_id = $event_id
        ORDER BY r.booking_date DESC";

$result = $conn->query($sql);

// Check if query failed
if (!$result) {
    echo "<div style='color:white; padding:20px; text-align:center;'>
            <h3>Database Error</h3>
            <p>The query failed. Error details:</p>
            <p><strong>" . $conn->error . "</strong></p>
          </div>";
    exit;
}
?>

<style>
    /* Styling for the glass panel */
    .glass-panel {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        max-width: 900px;
        margin: 40px auto;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
    .participant-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .participant-table th {
        text-align: left;
        padding: 15px;
        background: rgba(212, 175, 55, 0.2); /* Gold tint */
        color: #D4AF37;
        border-bottom: 2px solid #D4AF37;
        font-weight: bold;
        text-transform: uppercase;
    }
    .participant-table td {
        padding: 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        color: #ddd;
    }
    .participant-table tr:hover td {
        background: rgba(255,255,255,0.05);
    }
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        color: #D4AF37;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.3s;
    }
    .back-btn:hover { color: white; }
</style>

<div class="glass-panel">
    <a href="events.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Events</a>

    <h2 style="text-align:center; color:#fff; margin-bottom:5px;"><?php echo htmlspecialchars($event_name); ?></h2>
    <p style="text-align:center; color:#ccc; margin-bottom:30px; font-style:italic;">Participant List</p>

    <table class="participant-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Registered Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                $count = 1;
                while($row = $result->fetch_assoc()) {
                    // Fallback for date if booking_date is missing or NULL
                    $dateStr = isset($row['booking_date']) ? $row['booking_date'] : 'N/A';
                    $formattedDate = ($dateStr !== 'N/A') ? date('M d, Y h:i A', strtotime($dateStr)) : 'N/A';

                    echo "<tr>";
                    echo "<td>" . $count++ . "</td>";
                    echo "<td><strong>" . htmlspecialchars($row['username']) . "</strong></td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . $formattedDate . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#aaa; font-style:italic;'>No participants registered yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>