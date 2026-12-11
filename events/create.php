<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config.php';
include __DIR__ . '/../includes/header.php';

// Ensure this matches the ID in your CSS
$page_id = "create-event-page"; 
?>

<body id="<?php echo $page_id; ?>">

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'pending'): ?>
    <div class="glass-alert-popup">
        <h2>
            <i class="fas fa-check-circle"></i> Submission Successful!
        </h2>
        <p>
            Your event has been submitted and is currently 
            <span class="status-highlight">waiting for Admin's approval</span>
        </p>
        <a href="my_events.php" class="glass-alert-btn">Track Status</a>
        <a href="create.php" class="glass-close-link">Close</a>
    </div>
<?php endif; ?>

<div class="create-wrapper">
    <div class="glass-form-card" style="max-width: 1000px; margin: 40px auto;">
        <div class="form-header" style="text-align:center; margin-bottom:30px;">
            <h1 style="color:#D4AF37; font-weight:200; letter-spacing:5px;">CREATE EVENT</h1>
        </div>

        <form action="process_create.php" method="POST" enctype="multipart/form-data">
            <div class="input-row">
                <label class="input-label">EVENT TITLE</label>
                <input type="text" name="event_name" class="clean-input" placeholder="Enter title" required>
            </div>

            <div class="grid-2">
                <div class="input-row">
                    <label class="input-label">CATEGORY</label>
                    <select name="category" class="clean-input" style="color: white !important;" required>
                        <option value="" disabled selected style="color: #333;">Select Category</option>
                        <option value="Academic" style="color: #333;">Academic</option>
                        <option value="Workshop" style="color: #333;">Workshop</option>
                        <option value="Seminar" style="color: #333;">Seminar</option>
                        <option value="Competition" style="color: #333;">Competition</option>
                        <option value="Festival" style="color: #333;">Festival</option>
                        <option value="Sports" style="color: #333;">Sports</option>
                    </select>
                </div>
                <div class="input-row">
                    <label class="input-label">CAPACITY</label>
                    <input type="number" name="max_participants" class="clean-input" placeholder="Limit">
                </div>
            </div>

            <div class="input-row">
                <label class="input-label">DESCRIPTION</label>
                <textarea name="description" class="clean-input" rows="4" placeholder="Event details..."></textarea>
            </div>

            <div class="grid-2">
                <div class="input-row">
                    <label class="input-label">DATE</label>
                    <input type="date" name="date" class="clean-input" required>
                </div>
                <div class="input-row">
                    <label class="input-label">TIME</label>
                    <input type="time" name="time" class="clean-input" required>
                </div>
            </div>

            <div class="input-row">
                <label class="input-label">VENUE</label>
                <input type="text" name="venue" class="clean-input" placeholder="Location" required>
            </div>

            <button type="submit" class="submit-btn">PUBLISH EVENT</button>
        </form>
    </div>
</div>
</body>

<?php include __DIR__ . '/../includes/footer.php'; ?>