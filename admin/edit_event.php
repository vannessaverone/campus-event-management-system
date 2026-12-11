<?php 
// 1. START SESSION & CONFIG (MUST BE FIRST)
session_start();
require_once '../config.php'; 

// 2. SECURITY CHECK (Before including header/HTML)
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'staff') {
    header("Location: ../index.php");
    exit;
}

// 3. CHECK ID
if (!isset($_GET['id'])) {
    echo "<script>window.location.href='events.php';</script>";
    exit;
}

$id = intval($_GET['id']); 
$msg = "";

// 4. HANDLE FORM SUBMISSION
if (isset($_POST['update_event'])) {
    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $venue = $_POST['venue']; 
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $status = $_POST['status'];

    if (!empty($_FILES["poster"]["name"])) {
        $targetDir = "../uploads/";
        $fileName = time() . "_" . basename($_FILES["poster"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFilePath)) {
            $sql = "UPDATE events SET event_name=?, event_date=?, event_time=?, venue=?, description=?, category=?, status=?, poster_path=? WHERE event_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssi", $name, $date, $time, $venue, $desc, $category, $status, $fileName, $id);
        }
    } else {
        $sql = "UPDATE events SET event_name=?, event_date=?, event_time=?, venue=?, description=?, category=?, status=? WHERE event_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $name, $date, $time, $venue, $desc, $category, $status, $id);
    }

    if (isset($stmt) && $stmt->execute()) {
        $msg = "<div class='alert success' id='msg-box'><i class='fas fa-check-circle'></i> Event updated successfully!</div>";
    } else {
        $msg = "<div class='alert error' id='msg-box'><i class='fas fa-exclamation-triangle'></i> Error: " . $conn->error . "</div>";
    }
}

// 5. FETCH DATA
$sql = "SELECT * FROM events WHERE event_id = ?";
$stmt_fetch = $conn->prepare($sql);
$stmt_fetch->bind_param("i", $id);
$stmt_fetch->execute();
$row = $stmt_fetch->get_result()->fetch_assoc();

if (!$row) {
    // It's safe to include header here now for the error message
    include 'header.php'; 
    echo "<h3 style='color:white; text-align:center; margin-top:50px;'>Event not found.</h3>";
    exit;
}

$current_venue = $row['venue'] ?? '';
$current_poster = !empty($row['poster_path']) ? $row['poster_path'] : 'default_event.jpg';
$current_status = $row['status'] ?? 'pending';

// --- VISUALS START HERE ---
include 'header.php'; 
?>

<style>
    /* === MAIN CONTAINER STYLE === */
    .glass-panel {
        background: rgba(1, 40, 30, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 40px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: white;
        max-width: 800px;
        margin: 30px auto;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    }

    h3 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 300;
        letter-spacing: 1px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 15px;
    }

    /* === FORM GRID LAYOUT === */
    .form-grid { 
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 20px; 
    }
    .full-width { grid-column: span 2; }

    /* === INPUT FIELDS === */
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #D4AF37; /* Gold */
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: bold;
    }

    .form-group input, 
    .form-group select, 
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        color: white;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus, 
    .form-group select:focus, 
    .form-group textarea:focus {
        outline: none;
        border-color: #D4AF37;
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
    }

    /* === DROPDOWN VISIBILITY FIX === */
    .form-group select option {
        background-color: #022c22;
        color: white;
    }

    /* === FILE UPLOAD SECTION === */
    .file-upload-wrapper {
        display: flex;
        align-items: center;
        gap: 20px;
        background: rgba(255,255,255,0.05);
        padding: 15px;
        border-radius: 8px;
        border: 1px dashed rgba(255,255,255,0.3);
    }
    
    .current-poster-preview {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #D4AF37;
    }

    /* Custom File Input Styling */
    input[type="file"]::file-selector-button {
        background: #022c22;
        color: white;
        border: 1px solid #D4AF37;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 15px;
        transition: 0.3s;
    }
    input[type="file"]::file-selector-button:hover {
        background: #D4AF37;
        color: #022c22;
    }

    /* === BUTTONS === */
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }

    .btn-gold {
        flex: 2;
        background: #D4AF37;
        color: #022c22;
        border: none;
        padding: 14px;
        font-weight: bold;
        text-transform: uppercase;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
        font-size: 0.9rem;
    }
    .btn-gold:hover {
        background: #f1c40f;
        transform: translateY(-2px);
    }

    .btn-outline {
        flex: 1;
        background: transparent;
        color: white;
        border: 1px solid rgba(255,255,255,0.4);
        padding: 14px;
        text-align: center;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 0.9rem;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-outline:hover {
        border-color: #D4AF37;
        color: #D4AF37;
        background: rgba(255,255,255,0.05);
    }

    /* === ALERTS === */
    .alert {
        padding: 15px;
        margin-bottom: 25px;
        border-radius: 8px;
        text-align: center;
        font-weight: bold;
        animation: slideDown 0.4s ease-out;
    }
    .success { background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #10b981; }
    .error { background: rgba(231, 76, 60, 0.2); border: 1px solid #e74c3c; color: #e74c3c; }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="glass-panel">
    <h3><i class="fas fa-edit"></i> &nbsp; EDIT EVENT DETAILS</h3>
    
    <?php echo $msg; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="form-grid">
        
        <div class="form-group full-width">
            <label>Event Name</label>
            <input type="text" name="event_name" value="<?php echo htmlspecialchars($row['event_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Current Status</label>
            <select name="status">
                <option value="pending" <?php if($current_status == 'pending') echo 'selected'; ?>>Pending</option>
                <option value="approved" <?php if($current_status == 'approved') echo 'selected'; ?>>Approved</option>
                <option value="Open" <?php if($current_status == 'Open') echo 'selected'; ?>>Open (Booking Active)</option>
                <option value="Closed" <?php if($current_status == 'Closed') echo 'selected'; ?>>Closed (Booking Ended)</option>
                <option value="Cancelled" <?php if($current_status == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
        </div>

        <div class="form-group">
            <label>Event Category</label>
            <select name="category">
                <option value="Academic" <?php if($row['category']=='Academic') echo 'selected'; ?>>Academic</option>
                <option value="Sports" <?php if($row['category']=='Sports') echo 'selected'; ?>>Sports</option>
                <option value="Festival" <?php if($row['category']=='Festival') echo 'selected'; ?>>Festival</option>
                <option value="Workshop" <?php if($row['category']=='Workshop') echo 'selected'; ?>>Workshop</option>
                <option value="Seminar" <?php if($row['category']=='Seminar') echo 'selected'; ?>>Seminar</option>
                <option value="Competition" <?php if($row['category']=='Competition') echo 'selected'; ?>>Competition</option>
            </select>
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="event_date" value="<?php echo $row['event_date']; ?>" required>
        </div>

        <div class="form-group">
            <label>Time</label>
            <input type="time" name="event_time" value="<?php echo $row['event_time']; ?>" required>
        </div>

        <div class="form-group full-width">
            <label>Venue</label>
            <input type="text" name="venue" value="<?php echo htmlspecialchars($current_venue); ?>" required>
        </div>

        <div class="form-group full-width">
            <label>Description</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($row['description']); ?></textarea>
        </div>

        <div class="form-group full-width">
            <label>Event Poster</label>
            <div class="file-upload-wrapper">
                <img src="../uploads/<?php echo $current_poster; ?>" class="current-poster-preview" title="Current Poster">
                <div style="flex: 1;">
                    <p style="font-size: 0.8rem; color: #bbb; margin-bottom: 5px;">Change current poster (optional):</p>
                    <input type="file" name="poster" accept="image/*" style="border: none; padding: 0;">
                </div>
            </div>
        </div>

        <div class="full-width action-buttons">
            <button type="submit" name="update_event" class="btn-gold">
                <i class="fas fa-save"></i> Save Changes
            </button>
            
            <a href="events.php" class="btn-outline">
                 Back to List
            </a>
        </div>

    </form>
</div>

<script>
    setTimeout(function() {
        var msg = document.getElementById('msg-box');
        if (msg) {
            msg.style.transition = "opacity 0.5s";
            msg.style.opacity = "0";
            setTimeout(function() { msg.style.display = "none"; }, 500);
        }
    }, 4000);
</script>