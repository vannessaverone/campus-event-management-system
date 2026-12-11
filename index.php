<?php 
// 1. INCLUDE CONFIG
require_once 'config.php'; 
include 'includes/header.php'; 

// 2. FILTERING LOGIC
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'All';

// Get today's date so we don't show past events
$currentDate = date('Y-m-d');

// === FIXED SQL QUERY ===
// We select events that are 'approved' OR 'Open' AND are happening today or in the future.
$sql = "SELECT * FROM events 
        WHERE (status = 'approved' OR status = 'APPROVED' OR status = 'Open') 
        AND event_date >= '$currentDate'";

// Apply Category Filter if selected
if ($category_filter != 'All') {
    $safe_cat = $conn->real_escape_string($category_filter);
    $sql .= " AND category = '$safe_cat'";
}

// Order by date (Upcoming first)
$sql .= " ORDER BY event_date ASC";

$result = $conn->query($sql);
?>

<div class="hero-banner" style="background-image: url('assets/img/banner.jpg');">
    <div class="hero-content">
        <img src="assets/img/logo.jpg" alt="Logo" class="hero-logo" onerror="this.style.display='none'">
        <h1 class="hero-title">Campus Event Management System</h1>
        <p class="hero-subtitle">Discover. Participate. Inspire.</p>
        <div class="banner-divider"></div>
    </div>
</div>

<div class="main-container">
    
    <div class="filter-wrapper">
        <?php 
        $categories = ['All', 'Workshop', 'Seminar', 'Competition', 'Festival', 'Sports', 'Academic'];
        foreach ($categories as $cat): 
        ?>
            <a href="index.php?category=<?php echo $cat; ?>" 
               class="filter-btn <?php echo ($category_filter == $cat) ? 'active' : ''; ?>">
               <?php echo $cat; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center;">
        <h2 class="section-title">
            <?php echo ($category_filter == 'All') ? 'Upcoming Events' : htmlspecialchars($category_filter) . ' Events'; ?>
        </h2>
    </div>

    <div class="events-grid">
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                
                // IMAGE PATH HANDLING
                $posterName = !empty($row['poster_path']) ? $row['poster_path'] : ($row['banner'] ?? 'default.jpg');
                $uploadDir = defined('URL_UPLOADS') ? URL_UPLOADS : 'uploads/';
                $imagePath = $uploadDir . $posterName;
                
                $locationName = $row['location'] ?? $row['venue'] ?? 'TBA';
                
                // DATE FORMATTING
                $dateTimestamp = strtotime($row['event_date']);
                $month = date('M', $dateTimestamp);
                $day = date('d', $dateTimestamp);
                $fullDate = date('F j, Y', $dateTimestamp); 
                $timeFormatted = date('h:i A', strtotime($row['event_time'])); 
                
                // === BADGE LOGIC FIX ===
                $dbStatus = strtolower($row['status']); 

                // Default fallback
                $displayText = ucfirst($dbStatus);
                $badgeClass  = 'badge-' . $dbStatus;

                // Force "Approved" status to show as "OPEN" (Green)
                if ($dbStatus == 'approved' || $dbStatus == 'open') {
                    $displayText = 'OPEN';        
                    $badgeClass  = 'badge-open'; 
                } elseif ($dbStatus == 'cancelled') {
                    $displayText = 'CANCELLED';
                    $badgeClass  = 'badge-cancelled';
                } elseif ($dbStatus == 'closed') {
                    $displayText = 'CLOSED';
                    $badgeClass  = 'badge-closed';
                }

                $btnLink = "event_details.php?id=" . $row['event_id'];
                ?>
                
                <div class="glass-card event-card-wrapper">
                    <span class="status-badge <?php echo $badgeClass; ?>">
                        <?php echo $displayText; ?>
                    </span>

                    <div class="card-img-container">
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Event Poster" onerror="this.src='assets/img/default_event.jpg'">
                        <div class="date-badge">
                            <span><?php echo $month; ?></span>
                            <strong><?php echo $day; ?></strong>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <span class="category-badge"><?php echo htmlspecialchars($row['category']); ?></span>
                        <h3 class="card-title"><?php echo htmlspecialchars($row['event_name']); ?></h3>
                        
                        <div class="card-meta">
                            <div class="meta-row"><i class="far fa-calendar-alt"></i> <?php echo $fullDate; ?></div>
                            <div class="meta-row"><i class="far fa-clock"></i> <?php echo $timeFormatted; ?></div>
                            <div class="meta-row"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($locationName); ?></div>
                        </div>
                        
                        <a href="<?php echo $btnLink; ?>" class="btn-glass">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='empty-state-container'>";
            echo "<p>No upcoming events found in this category.</p>";
            echo "<a href='index.php?category=All' class='filter-btn active'>View All Events</a>";
            echo "</div>";
        }
        ?>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
?>