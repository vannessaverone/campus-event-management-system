<?php 
// 1. INCLUDE HEADER (This handles Session Check & DB Config)
include 'header.php'; 
?>

<div class="page-header">
    <h1 class="page-title">Dashboard Overview</h1>
</div>

<style>
    /* Stats Grid Styles */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
        gap: 30px; margin-bottom: 50px;
    }
    .stat-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px; border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex; align-items: center; transition: transform 0.3s;
    }
    .stat-card:hover { transform: translateY(-5px); border-color: #D4AF37; }
    .stat-icon {
        background: #D4AF37; color: #002366;
        width: 60px; height: 60px; border-radius: 50%;
        display: flex; justify-content: center; align-items: center;
        font-size: 1.5rem; margin-right: 20px; flex-shrink: 0;
    }
    .stat-info h3 { font-size: 2.5rem; margin: 0; color: white; }
    .stat-info p { margin: 0; color: #ccc; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }

    /* Table Styles */
    .admin-table {
        width: 100%; border-collapse: collapse; margin-top: 20px;
        background: rgba(255, 255, 255, 0.05); border-radius: 10px; overflow: hidden;
    }
    .admin-table th, .admin-table td {
        padding: 15px; text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.1); color: #ddd;
    }
    .admin-table th { background: rgba(0, 0, 0, 0.3); color: #D4AF37; font-weight: bold; }
    
    .btn-action {
        padding: 8px 12px; text-decoration: none; border-radius: 5px;
        font-size: 0.85rem; margin-right: 5px; font-weight: bold; transition: 0.2s;
        display: inline-block;
    }
    .btn-green { background: #28a745; color: white; border: none; cursor: pointer; }
    .btn-red { background: #dc3545; color: white; border: none; cursor: pointer; }
    .btn-green:hover { background: #218838; }
    .btn-red:hover { background: #c82333; }

    .status-badge {
        padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;
        text-transform: uppercase; font-weight: bold; display: inline-block;
    }
    .status-pending, .status-PENDING { background: #ffc107; color: #000; }
    .status-approved, .status-APPROVED, .status-open, .status-OPEN { background: #28a745; color: white; }
    .status-rejected, .status-REJECTED { background: #dc3545; color: white; }
</style>

<?php
// === DATABASE QUERIES ===

function safeCount($conn, $sql) {
    $res = $conn->query($sql);
    return ($res && $res->num_rows > 0) ? $res->fetch_assoc()['total'] : 0;
}

$event_count   = safeCount($conn, "SELECT COUNT(*) as total FROM events");
$student_count = safeCount($conn, "SELECT COUNT(*) as total FROM user WHERE role='student'");
$public_count  = safeCount($conn, "SELECT COUNT(*) as total FROM user WHERE role='public'");
$staff_count   = safeCount($conn, "SELECT COUNT(*) as total FROM user WHERE role='staff'");

// 2. FETCH REQUESTS (Corrected JOIN and Column aliases)
$events_sql = "SELECT e.*, u.username as requester_name, u.role as requester_role 
               FROM events e 
               LEFT JOIN user u ON e.user_id = u.id 
               WHERE (UPPER(e.status) = 'PENDING' OR e.status IS NULL OR e.status = '')
               ORDER BY e.created_at DESC LIMIT 10";

$events_result = $conn->query($events_sql);
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info"><h3><?php echo $event_count; ?></h3><p>Total Events</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info"><h3><?php echo $student_count; ?></h3><p>Students</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-info"><h3><?php echo $public_count; ?></h3><p>Public Users</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
        <div class="stat-info"><h3><?php echo $staff_count; ?></h3><p>Staff</p></div>
    </div>
</div>

<h2 style="color: #D4AF37; margin-bottom: 20px;">Quick Actions</h2>
<div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 50px;">
    <a href="events.php" style="padding: 15px 30px; background: #D4AF37; color: #002366; text-decoration: none; border-radius: 8px; font-weight: bold;">
        <i class="fas fa-list"></i> Manage All Events
    </a>
    <a href="../events/create.php" style="padding: 15px 30px; border: 1px solid #D4AF37; color: #D4AF37; text-decoration: none; border-radius: 8px; font-weight: bold;">
        <i class="fas fa-plus"></i> Add New Event
    </a>
</div>

<h2 style="color: #fff; margin-bottom: 20px; border-bottom: 1px solid #D4AF37; padding-bottom: 10px;">Recent Event Requests</h2>

<?php if ($events_result && $events_result->num_rows > 0): ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Event Details</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($event = $events_result->fetch_assoc()): ?>
            <tr>
                <td>
                    <strong style="color:white; font-size:1.1em;"><?php echo htmlspecialchars($event['event_name']); ?></strong><br>
                    <small style="color: #D4AF37;">
                        Requested by: <strong><?php echo htmlspecialchars($event['requester_name'] ?? 'Unknown'); ?></strong> 
                        (<?php echo ucfirst(htmlspecialchars($event['requester_role'] ?? 'N/A')); ?>)
                    </small>
                </td>
                <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                
                <td>
                    <?php $statusRaw = !empty($event['status']) ? $event['status'] : 'PENDING'; ?>
                    <span class="status-badge status-<?php echo $statusRaw; ?>">
                        <?php echo ucfirst($statusRaw); ?>
                    </span>
                </td>

                <td>
                    <?php if (($event['requester_role'] === 'staff' || $event['requester_role'] === 'admin') && strtoupper($event['status']) === 'OPEN'): ?>
                        <span style="color: #D4AF37; font-size: 0.85rem; font-style: italic;">
                            <i class="fas fa-user-shield"></i> System Managed
                        </span>
                    <?php else: ?>
                        <a href="update_status.php?id=<?php echo $event['event_id']; ?>&status=approved" 
                           class="btn-action btn-green"
                           onclick="return confirm('Approve this event?');">
                           <i class="fas fa-check"></i> Approve
                        </a>

                        <a href="update_status.php?id=<?php echo $event['event_id']; ?>&status=rejected" 
                           class="btn-action btn-red"
                           onclick="return confirm('Reject this event?');">
                           <i class="fas fa-times"></i> Reject
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div style="padding: 40px; text-align: center; background: rgba(255,255,255,0.05); border-radius: 10px; border: 1px dashed rgba(255,255,255,0.1);">
        <i class="fas fa-inbox" style="font-size: 2rem; color: #444; margin-bottom: 10px;"></i>
        <p style="color: #888; margin: 0;">No new event requests to process.</p>
    </div>
<?php endif; ?>

<br><br>
</div> 
</body>
</html>