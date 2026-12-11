<?php 
include 'header.php'; 
require_once 'admin_check.php';
require_once '../config.php'; // Ensure DB connection is here

// === 1. HANDLE EVENT DELETION ===
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // Sanitize ID
    
    $query = $conn->query("SELECT poster_path FROM events WHERE event_id = $id");
    $row = $query->fetch_assoc();
    
    if ($row) {
        $imagePath = "../uploads/" . $row['poster_path'];
        if (!empty($row['poster_path']) && file_exists($imagePath)) {
            unlink($imagePath); // Delete image file
        }
        
        $conn->query("DELETE FROM events WHERE event_id = $id");
        echo "<script>window.location.href='events.php';</script>"; 
    }
}

// === 2. HANDLE ADD EVENT ===
$msg = "";
if (isset($_POST['add_event'])) {
    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $venue = $_POST['venue'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    // Image Upload Logic
    $targetDir = "../uploads/";
    $fileName = basename($_FILES["poster"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["poster"]["tmp_name"]);
    
    if($check !== false) {
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFilePath)) {
            // Image uploaded, insert into DB
            $stmt = $conn->prepare("INSERT INTO events (event_name, event_date, event_time, venue, description, poster_path, category) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $name, $date, $time, $venue, $desc, $fileName, $category);
            
            if ($stmt->execute()) {
                $msg = "<div class='alert success'>Event Added Successfully!</div>";
            } else {
                $msg = "<div class='alert error'>Database Error: " . $conn->error . "</div>";
            }
            $stmt->close();
        } else {
            $msg = "<div class='alert error'>Failed to upload image. Check folder permissions.</div>";
        }
    } else {
         $msg = "<div class='alert error'>File is not an image.</div>";
    }
}
?>

<style>
    /* === LAYOUT CONTAINER === */
    .content-wrapper {
        max-width: 1000px; /* Limits width so it's not too wide */
        margin: 0 auto;    /* Centers the content */
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    /* GLASS CARD STYLE */
    .glass-panel {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
    }

    h3 {
        color: #D4AF37;
        margin-top: 0;
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* FORM STYLES - GRID FOR COMPACTNESS */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* Two columns for inputs */
        gap: 20px;
    }

    /* Make description and buttons span full width */
    .full-width { grid-column: span 2; }

    .form-group { margin-bottom: 0; } /* Spacing handled by grid gap */
    
    label { display: block; margin-bottom: 8px; color: #D4AF37; font-size: 0.9rem; font-weight: bold; }
    
    input, textarea, select {
        width: 100%;
        padding: 12px;
        background: rgba(0,0,0,0.3);
        border: 1px solid #555;
        color: white;
        border-radius: 8px;
        box-sizing: border-box; /* Important for padding */
    }
    
    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: #D4AF37;
    }

    .btn-gold {
        width: 100%;
        padding: 15px;
        background: #D4AF37;
        border: none;
        font-weight: bold;
        color: #002366;
        cursor: pointer;
        border-radius: 8px;
        font-size: 1rem;
        transition: 0.3s;
    }
    .btn-gold:hover { background: #fff; }

    /* TABLE STYLES */
    .table-responsive { overflow-x: auto; }

    .event-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .event-table th {
        text-align: left;
        padding: 15px;
        color: #D4AF37;
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }

    .event-table td {
        padding: 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        vertical-align: middle;
    }

    .poster-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #444;
    }

    /* ACTION BUTTONS */
    .action-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .action-btn {
        width: 35px;
        height: 35px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        text-decoration: none;
        color: white;
        transition: 0.2s;
        font-size: 1rem;
    }
    
    .action-btn:hover { transform: translateY(-2px); }
    
    .btn-view { background: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3); }
    .btn-view:hover { background: #2ecc71; color: white; }

    .btn-edit { background: rgba(52, 152, 219, 0.2); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.3); }
    .btn-edit:hover { background: #3498db; color: white; }

    .btn-delete { background: rgba(255, 68, 68, 0.2); color: #ff4444; border: 1px solid rgba(255, 68, 68, 0.3); }
    .btn-delete:hover { background: #ff4444; color: white; }
    
    /* ALERTS */
    .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; }
    .success { background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #aaffaa; }
    .error { background: rgba(255, 68, 68, 0.2); border: 1px solid #ff4444; color: #ffaaaa; }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
    }
</style>

<div class="page-header">
    <h1 class="page-title">Manage Events</h1>
</div>

<div class="content-wrapper">
    
    <div class="glass-panel">
        <h3><i class="fas fa-plus-circle"></i> Create New Event</h3>
        <?php echo $msg; ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                
                <div class="form-group">
                    <label>Event Name</label>
                    <input type="text" name="event_name" required placeholder="e.g. Annual Tech Talk">
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="" disabled selected>-Select Category-</option>
    
                        <option value="Academic">Academic</option>
                        <option value="Sports">Sports</option>
                        <option value="Cultural">Cultural</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Competition">Competition</option> 
                        <option value="Seminar">Seminar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="event_date" required>
                </div>

                <div class="form-group">
                    <label>Time</label>
                    <input type="time" name="event_time" required>
                </div>

                <div class="form-group full-width">
                    <label>Venue</label>
                    <input type="text" name="venue" required placeholder="e.g. Main Auditorium">
                </div>

                <div class="form-group full-width">
                    <label>Description (Optional)</label>
                    <textarea name="description" rows="3" placeholder="Enter event details..."></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Event Poster</label>
                    <input type="file" name="poster" accept="image/*" required style="padding-top: 8px;">
                </div>

                <div class="form-group full-width">
                    <button type="submit" name="add_event" class="btn-gold">Create Event</button>
                </div>

            </div>
        </form>
    </div>

    <div class="glass-panel">
        <h3><i class="fas fa-list"></i> Existing Events</h3>
        
        <div class="table-responsive">
            <table class="event-table">
                <thead>
                    <tr>
                        <th width="80">Poster</th>
                        <th>Event Details</th>
                        <th>Date & Time</th>
                        <th>Venue</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM events ORDER BY event_date DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $current_id = $row['event_id']; 
                            echo "<tr>";
                            // Poster
                            echo "<td><img src='../uploads/".$row['poster_path']."' class='poster-thumb'></td>";
                            
                            // Name & Category
                            echo "<td>
                                    <strong style='font-size:1.1rem;'>".htmlspecialchars($row['event_name'])."</strong>
                                    <br>
                                    <span style='color:#D4AF37; font-size:0.85rem; text-transform:uppercase;'>".htmlspecialchars($row['category'])."</span>
                                  </td>";
                            
                            // Date
                            echo "<td>
                                    ".date('M d, Y', strtotime($row['event_date']))."<br>
                                    <small style='color:#ccc'>".date('h:i A', strtotime($row['event_time']))."</small>
                                  </td>";
                            
                            // Venue
                            echo "<td>".htmlspecialchars($row['venue'])."</td>";
                            
                            // Actions
                            echo "<td>";
                                echo "<div class='action-group'>";
                                    echo "<a href='event_participants.php?id=".$current_id."' class='action-btn btn-view' title='View Participants'><i class='fas fa-users'></i></a>";
                                    echo "<a href='edit_event.php?id=".$current_id."' class='action-btn btn-edit' title='Edit Event'><i class='fas fa-edit'></i></a>";
                                    echo "<a href='events.php?delete=".$current_id."' class='action-btn btn-delete' onclick='return confirm(\"Are you sure? This will delete the event and its poster.\")' title='Delete Event'><i class='fas fa-trash'></i></a>";
                                echo "</div>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding:30px; color:#ccc;'>No events found. Start by creating one!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>