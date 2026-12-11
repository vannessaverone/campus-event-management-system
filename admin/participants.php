<?php 
include 'header.php'; 
// Ensure security check exists (same as users.php)
if (file_exists('admin_check.php')) {
    require_once 'admin_check.php';
}
require_once '../config.php'; 

// === HANDLE DELETION (Cancel Registration) ===
if (isset($_GET['delete'])) {
    $reg_id = intval($_GET['delete']); 
    
    // MATCHES DATABASE: table is 'registrations', primary key is 'id'
    $del_sql = "DELETE FROM registrations WHERE id = $reg_id";
    
    if($conn->query($del_sql)) {
        echo "<script>window.location.href='participants.php?msg=deleted';</script>";
    } else {
        echo "<script>alert('Error deleting registration.');</script>";
    }
}
?>

<style>
    /* Consistent "Glass" Theme (Matches users.php) */
    .table-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 40px;
        overflow-x: auto;
    }

    .section-title {
        color: #D4AF37;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.5rem;
    }

    table { width: 100%; border-collapse: collapse; color: white; }
    
    th {
        text-align: left; padding: 15px; color: #D4AF37;
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;
    }
    
    td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover { background: rgba(255, 255, 255, 0.05); }

    /* Action Button */
    .btn-cancel {
        background: rgba(239, 68, 68, 0.15); 
        color: #ef4444; 
        border: 1px solid rgba(239, 68, 68, 0.3);
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 0.85rem;
        text-transform: uppercase;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
    }
    
    .btn-cancel:hover {
        background: #ef4444;
        color: white;
    }

    .alert-success {
        background: rgba(46, 204, 113, 0.2); 
        color: #2ecc71; 
        padding: 15px; 
        border-radius: 5px; 
        margin-bottom: 20px; 
        border: 1px solid #2ecc71;
    }
</style>

<div class="page-header">
    <h1 class="page-title">Manage Event Registrations</h1>
</div>

<div class="table-card">
    <h2 class="section-title"><i class="fas fa-list-alt"></i> Participant List</h2>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert-success">
            Registration cancelled successfully.
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Student User</th>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Registered On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // JOIN Logic: 
            // registrations.user_id -> user.id
            // registrations.event_id -> events.event_id
            $sql = "SELECT 
                        r.id as reg_id, 
                        u.fullname, 
                        e.event_name, 
                        e.event_date, 
                        r.booking_date 
                    FROM registrations r
                    JOIN user u ON r.user_id = u.id
                    JOIN events e ON r.event_id = e.event_id
                    ORDER BY r.booking_date DESC";
            
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>#" . $row['reg_id'] . "</td>";
                    echo "<td><strong>" . htmlspecialchars($row['fullname']) . "</strong></td>";
                    echo "<td>" . htmlspecialchars($row['event_name']) . "</td>";
                    echo "<td>" . date('M d, Y', strtotime($row['event_date'])) . "</td>";
                    echo "<td>" . date('M d, Y | h:i A', strtotime($row['booking_date'])) . "</td>";
                    echo "<td>
                            <a href='participants.php?delete=".$row['reg_id']."' 
                               class='btn-cancel' 
                               onclick='return confirm(\"Are you sure you want to remove this student from the event?\")'>
                               <i class='fas fa-times'></i> Cancel
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center; padding:40px; color: #ccc;'>No registrations found yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>