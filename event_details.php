<?php
// event_details.php
session_start();
require_once 'config.php'; 
include 'includes/header.php'; // Ensure header.php links to your assets/css/style.css

// --- (Database Logic remains the same) ---
if (!isset($_GET['id'])) { echo "<script>window.location='index.php';</script>"; exit; }
$event_id = intval($_GET['id']); 
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) { echo "<h2 style='color:white;text-align:center;'>Event not found.</h2>"; include 'includes/footer.php'; exit; }

// Setup Variables
$poster = !empty($row['poster_path']) ? 'uploads/' . $row['poster_path'] : 'assets/img/default_event.jpg';
if (!empty($row['banner'])) $poster = 'uploads/' . $row['banner']; 
$date = date('F j, Y', strtotime($row['event_date']));
$time = date('h:i A', strtotime($row['event_time']));

// Logic for Capacity/User
$current_participants = $conn->query("SELECT COUNT(*) FROM registrations WHERE event_id=$event_id")->fetch_row()[0];
$is_full = ($current_participants >= $row['max_participants']);
$user_id = $_SESSION['user_id'] ?? 0;
$is_registered = false;
if($user_id) {
    $check = $conn->query("SELECT * FROM registrations WHERE event_id=$event_id AND user_id=$user_id");
    if($check->num_rows > 0) $is_registered = true;
}
?>

<div class="details-container">
    
    <div class="poster-section">
        <img src="<?php echo htmlspecialchars($poster); ?>" class="main-poster" alt="Event Poster">
    </div>

    <div class="info-section">
        <h1 class="details-title"><?php echo htmlspecialchars($row['event_name']); ?></h1>

        <div class="meta-grid">
            <div class="meta-item">
                <strong>Date</strong> <span><?php echo $date; ?></span>
            </div>
            <div class="meta-item">
                <strong>Time</strong> <span><?php echo $time; ?></span>
            </div>
            <div class="meta-item">
                <strong>Venue</strong> <span><?php echo htmlspecialchars($row['venue']); ?></span>
            </div>
            <div class="meta-item">
                <strong>Availability</strong> 
                <span style="color: <?php echo $is_full ? '#ef4444' : '#4ade80'; ?>">
                    <?php echo $current_participants . " / " . $row['max_participants']; ?>
                </span>
            </div>
        </div>

        <div class="event-description">
            <h3 style="color:var(--accent-gold);">Description</h3>
            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
        </div>

        <?php if (!$user_id): ?>
            <a href="auth/login.php" class="btn-register btn-active">Login to Register</a>
        <?php else: ?>
            <form action="event_register.php" method="POST">
                <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
                
                <?php if ($is_registered): ?>
                    <button type="submit" name="action" value="cancel" class="btn-register btn-disabled" style="background:#ef4444; color:white; border:none;">Cancel Registration</button>
                <?php elseif ($is_full): ?>
                    <button type="button" class="btn-register btn-disabled">Full</button>
                <?php else: ?>
                    <button type="submit" name="action" value="register" class="btn-register btn-active">Register Now</button>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <a href="index.php" style="color:var(--accent-gold); text-decoration:none;">&larr; Back to Events</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>