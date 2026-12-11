<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config.php';

// Authentication Check
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../auth/login.php"); 
    exit; 
}

$user_id = $_SESSION['user_id'];
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch Event Details and Verify Ownership
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ? AND created_by = ?");
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    die("Event not found or you do not have permission to edit it.");
}

include __DIR__ . '/../includes/header.php';
?>

<body id="create-event-page"> <div class="create-wrapper">
    <div class="glass-form-card" style="max-width: 600px; margin: 40px auto; padding: 40px;">
        <div class="form-header" style="text-align:center; margin-bottom:30px;">
            <h1 style="color:#D4AF37; font-weight:200; letter-spacing:5px;">EDIT EVENT</h1>
        </div>

        <form action="process_edit.php" method="POST">
            <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">

            <div class="input-row">
                <label class="input-label">EVENT TITLE</label>
                <input type="text" name="event_name" class="clean-input" 
                       value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
            </div>

            <div class="grid-2">
                <div class="input-row">
                    <label class="input-label">CATEGORY</label>
                    <select name="category" class="clean-input" required>
                        <?php 
                        $categories = ['Academic', 'Workshop', 'Seminar', 'Competition', 'Festival', 'Sports'];
                        foreach ($categories as $cat) {
                            $selected = ($event['category'] == $cat) ? 'selected' : '';
                            echo "<option value='$cat' $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="input-row">
                    <label class="input-label">CAPACITY</label>
                    <input type="number" name="max_participants" class="clean-input" 
                           value="<?php echo $event['max_participants']; ?>">
                </div>
            </div>

            <div class="input-row">
                <label class="input-label">DESCRIPTION</label>
                <textarea name="description" class="clean-input" rows="4"><?php echo htmlspecialchars($event['description']); ?></textarea>
            </div>

            <div class="grid-2">
                <div class="input-row">
                    <label class="input-label">DATE</label>
                    <input type="date" name="date" class="clean-input" 
                           value="<?php echo $event['event_date']; ?>" required>
                </div>
                <div class="input-row">
                    <label class="input-label">TIME</label>
                    <input type="time" name="time" class="clean-input" 
                           value="<?php echo $event['event_time']; ?>" required>
                </div>
            </div>

            <div class="input-row">
                <label class="input-label">VENUE</label>
                <input type="text" name="venue" class="clean-input" 
                       value="<?php echo htmlspecialchars($event['venue']); ?>" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" class="submit-btn" style="flex: 2;">SAVE CHANGES</button>
                <a href="../user/my_registrations.php" class="submit-btn" 
                   style="flex: 1; background: rgba(255,255,255,0.1); color: #fff; text-align: center; text-decoration: none;">CANCEL</a>
            </div>
        </form>
    </div>
</div>
</body>

<?php include __DIR__ . '/../includes/footer.php'; ?>