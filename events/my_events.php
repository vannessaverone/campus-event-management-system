<?php
session_start();
require_once __DIR__ . '/../config.php';
include __DIR__ . '/../includes/header.php';

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ==========================================
// 2. HANDLE CANCELLATION
// ==========================================
if (isset($_GET['cancel_id'])) {
    $reg_id = intval($_GET['cancel_id']);
    $del_stmt = $conn->prepare("DELETE FROM registrations WHERE id = ? AND user_id = ?");
    $del_stmt->bind_param("ii", $reg_id, $user_id);
    
    if ($del_stmt->execute()) {
        echo "<script>window.location.href='my_events.php?view=attending&msg=cancelled';</script>";
        exit();
    }
}

// 3. Determine View (Default to 'hosting')
$view = isset($_GET['view']) ? $_GET['view'] : 'hosting';

// 4. Fetch Data
if ($view === 'attending') {
    // Attendees View
    $sql = "SELECT e.*, r.id as reg_id 
            FROM events e 
            JOIN registrations r ON e.event_id = r.event_id 
            WHERE r.user_id = ? 
            ORDER BY e.event_date ASC";
} else {
    // Host View (Fixed: uses user_id)
    $sql = "SELECT * FROM events WHERE user_id = ? ORDER BY event_date ASC";
}

$stmt = $conn->prepare($sql);
if ($stmt === false) { die("Database Error: " . $conn->error); }
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
    .dashboard-badge {
        display: inline-block; /* Keeps badge inside the cell */
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #000; /* Black text for readability */
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .badge-pending { background-color: #facc15; } /* Yellow */
    .badge-approved { background-color: #4ade80; } /* Green */
    .badge-rejected { background-color: #ef4444; color: white; } /* Red */
    .badge-confirmed { background-color: #4ade80; } /* Green */
</style>

<div class="glass-table-container">
    
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #D4AF37; font-weight: 200; letter-spacing: 3px; margin-bottom: 10px;">
            MY DASHBOARD
        </h2>
        <p style="color: #aaa; font-style: italic;">Manage your events and registrations</p>
        
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cancelled'): ?>
            <div style="margin-top: 15px;">
                <span style="color: #ff6b6b; border: 1px solid #ff6b6b; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                    <i class="fas fa-check"></i> Registration Cancelled
                </span>
            </div>
        <?php endif; ?>
    </div>

    <div class="tab-nav">
        <a href="my_events.php?view=hosting" class="tab-btn <?php echo ($view === 'hosting') ? 'active' : ''; ?>">Hosting</a>
        <a href="my_events.php?view=attending" class="tab-btn <?php echo ($view === 'attending') ? 'active' : ''; ?>">Attending</a>
    </div>

    <?php if ($view === 'hosting'): ?>
        <div style="text-align: right; margin-bottom: 15px;">
            <a href="create.php" style="background: #D4AF37; color: #000; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                <i class="fas fa-plus"></i> Create New Event
            </a>
        </div>
    <?php endif; ?>

    <table class="glass-table">
        <thead>
            <tr>
                <th>Event Title</th>
                <th>Date & Time</th>
                <th>Venue</th>
                <th><?php echo ($view === 'hosting') ? 'Status' : 'Action'; ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    
                    <?php 
                        $action_html = '';

                        if ($view === 'hosting') {
                            // --- HOST STATUS ---
                            $status_text = isset($row['status']) ? strtoupper($row['status']) : 'PENDING';
                            
                            // Determine color class
                            $badge_class = 'badge-pending'; 
                            if (in_array($status_text, ['OPEN', 'APPROVED'])) $badge_class = 'badge-approved';
                            elseif (in_array($status_text, ['REJECTED', 'CANCELLED'])) $badge_class = 'badge-rejected';
                            
                            // UPDATED: Uses 'dashboard-badge' class defined in style block above
                            $action_html = "<span class='dashboard-badge $badge_class'>$status_text</span>";
                        } 
                        else {
                            // --- ATTENDEE CANCEL BUTTON ---
                            $reg_id = $row['reg_id'];
                            $action_html = "
                                <a href='my_events.php?cancel_id=$reg_id' 
                                   onclick=\"return confirm('Cancel this registration?');\"
                                   style='color: #ff6b6b; font-weight: bold; font-size: 0.9rem; border: 1px solid #ff6b6b; padding: 5px 10px; border-radius: 4px; text-decoration: none;'>
                                   <i class='fas fa-times'></i> Cancel
                                </a>";
                        }
                    ?>

                    <tr>
                        <td>
                            <strong style="font-size: 1.1em; color: #fff;"><?php echo htmlspecialchars($row['event_name']); ?></strong><br>
                            <?php if(isset($row['category'])): ?>
                                <span style="font-size: 0.85em; color: #D4AF37; text-transform: uppercase;"><?php echo htmlspecialchars($row['category']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($row['event_date'])); ?><br>
                            <span style="color: #888; font-size: 0.9em;"><?php echo date('h:i A', strtotime($row['event_time'])); ?></span>
                        </td>
                        <td><span style="color: #ddd;"><?php echo htmlspecialchars($row['venue']); ?></span></td>
                        <td><?php echo $action_html; ?></td>
                    </tr>

                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 50px; color: #777;">
                        <i class="fas fa-folder-open" style="font-size: 2.5rem; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p><?php echo ($view === 'hosting') ? "You haven't hosted any events." : "You haven't registered for any events."; ?></p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>