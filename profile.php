<?php
session_start();
require_once 'config.php';
include 'includes/header.php'; 

// --- 1. Security & Data Fetching ---
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='auth/login.php';</script>";
    exit;
}

$current_id = $_SESSION['user_id'];
$msg = "";

$sql_fetch = "SELECT * FROM user WHERE id = ?";
$stmt_fetch = $conn->prepare($sql_fetch);

if ($stmt_fetch) {
    $stmt_fetch->bind_param("i", $current_id);
    $stmt_fetch->execute();
    $user = $stmt_fetch->get_result()->fetch_assoc();
} else {
    die("Database Error: " . $conn->error);
}

// --- 2. Handle Update ---
if (isset($_POST['update_profile'])) {
    $new_fullname = $_POST['fullname'];
    $new_email = $_POST['email'];
    $new_password = $_POST['password'];

    if (!empty($new_password)) {
        $hashed_pass = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET fullname = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $new_fullname, $new_email, $hashed_pass, $current_id);
    } else {
        $sql = "UPDATE user SET fullname = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $new_fullname, $new_email, $current_id);
    }

    if ($stmt && $stmt->execute()) {
        $_SESSION['username'] = $new_fullname; 
        $user['fullname'] = $new_fullname;
        $user['email'] = $new_email;
        $msg = "<div class='alert-success'><i class='fas fa-check-circle'></i> Updated Successfully!</div>";
    } else {
        $msg = "<div class='alert-error'>Update failed: " . $conn->error . "</div>";
    }
}
?>

<style>
    /* 1. Deep Blue Background (Forces the whole page dark) */
    body {
        background-color: #051622; /* Fallback */
        margin: 0;
    }

    #profile-page {
        /* The Deep Navy Blue Gradient Background */
        background: linear-gradient(135deg, #051622 0%, #0a2e45 100%) !important;
        min-height: calc(100vh - 70px); /* Full height minus header */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        position: relative;
    }

    /* 2. The Glass Card (Dark Blue Tint) */
    .profile-card {
        width: 100%;
        max-width: 500px;
        /* Semi-transparent dark blue to blend with background */
        background: rgba(13, 36, 60, 0.6); 
        backdrop-filter: blur(20px);         /* The blur effect */
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1); /* Subtle white border */
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5); /* Deep shadow */
        text-align: center;
        color: white;
    }

    /* 3. Icon & Text Styling */
    .profile-icon {
        font-size: 4.5rem;
        color: #d4af37; /* Gold Icon */
        margin-bottom: 20px;
        filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.3));
    }

    .profile-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.8rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin: 0 0 10px 0;
        color: white;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 18px;
        border: 1px solid #d4af37;
        color: #d4af37;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 30px;
        background: rgba(212, 175, 55, 0.1);
    }

    /* 4. Inputs (Darker than the card) */
    .profile-form-group {
        text-align: left;
        margin-bottom: 20px;
    }

    .profile-form-group label {
        display: block;
        color: #d4af37; /* Gold Label */
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 8px;
        letter-spacing: 1px;
    }

    .profile-input {
        width: 100%;
        padding: 14px 16px;
        /* Dark background for input so text pops */
        background: rgba(0, 0, 0, 0.2) !important; 
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 10px;
        color: white !important;
        font-size: 1rem;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .profile-input:focus {
        outline: none;
        border-color: #d4af37 !important;
        background: rgba(0, 0, 0, 0.4) !important;
    }

    /* 5. Gold Button */
    .btn-gold-block {
        width: 100%;
        padding: 16px;
        margin-top: 15px;
        /* Gold Gradient */
        background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
        color: #051622; /* Dark text on gold button */
        border: none;
        border-radius: 10px;
        font-weight: 800;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
    }

    .btn-gold-block:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
    }

    .back-link {
        display: block;
        margin-top: 25px;
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
    }
    .back-link:hover { color: white; }

    /* Alerts */
    .alert-success { 
        background: rgba(46, 204, 113, 0.2); 
        color: #2ecc71; 
        padding: 12px; 
        border-radius: 8px; 
        margin-bottom: 20px; 
        border: 1px solid rgba(46, 204, 113, 0.3);
    }
    .alert-error { 
        background: rgba(231, 76, 60, 0.2); 
        color: #e74c3c; 
        padding: 12px; 
        border-radius: 8px; 
        margin-bottom: 20px; 
        border: 1px solid rgba(231, 76, 60, 0.3);
    }
</style>

<div id="profile-page">
    <div class="profile-card">
        
        <div class="profile-header">
            <i class="fas fa-user-circle profile-icon"></i>
            
            <h2 class="profile-title">My Profile</h2>
            
            <span class="role-badge"><?php echo htmlspecialchars(strtoupper($user['role'])); ?> Account</span>
        </div>
        
        <?php echo $msg; ?>

        <form method="POST">
            <div class="profile-form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="profile-input" 
                       value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>

            <div class="profile-form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="profile-input" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="profile-form-group">
                <label>New Password</label>
                <input type="password" name="password" class="profile-input" 
                       placeholder="Leave blank to keep current password">
            </div>

            <button type="submit" name="update_profile" class="btn-gold-block">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>

        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<script>
    // Fade out alerts after 3 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-success, .alert-error');
        alerts.forEach(alert => {
            alert.style.opacity = "0";
            alert.style.transition = "opacity 0.5s";
            setTimeout(() => alert.style.display = "none", 500);
        });
    }, 3000);
</script>

<?php include 'includes/footer.php'; ?>