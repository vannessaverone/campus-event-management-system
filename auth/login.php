<?php
// 1. Start Session & Load Config
session_start();

// Adjust path if your config is in a different folder
require_once '../config.php';

// 2. Prevent Auto-Redirect Loop (If already logged in)
if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // If logged in as Staff OR Admin, go to Dashboard
    if (isset($_SESSION['role']) && ($_SESSION['role'] === 'staff' || $_SESSION['role'] === 'admin')) {
        header("Location: ../admin/index.php"); 
    } else {
        // Everyone else goes to Home
        header("Location: ../index.php");
    }
    exit;
}

// 3. Login Verification Logic
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Clear old session if exists
    if(isset($_SESSION['user_id'])) {
        session_unset();
    }

    $input_user = trim($_POST['username']); 
    $password   = $_POST['password'];
    $role       = $_POST['role']; 

    if (empty($input_user) || empty($password)) {
        $error_msg = "Please enter username/email and password.";
    } else {
        // QUERY: Check credentials based on the selected role
        $sql = "SELECT id, username, password, role FROM user WHERE (username = ? OR email = ?) AND role = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sss", $input_user, $input_user, $role);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                
                // Verify Hashed Password
                if (password_verify($password, $row['password'])) {
                    // Login Success
                    $_SESSION['user_id']  = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['role']     = $row['role'];

                    // === FIX IS HERE ===
                    // Redirect 'staff' AND 'admin' to the Dashboard
                    if ($row['role'] === 'staff' || $row['role'] === 'admin') {
                        header("Location: ../admin/index.php"); 
                    } else {
                        header("Location: ../index.php"); 
                    }
                    exit;

                } else {
                    $error_msg = "Incorrect password.";
                }
            } else {
                $error_msg = "No " . htmlspecialchars($role) . " account found.";
            }
            $stmt->close();
        } else {
            $error_msg = "Database error: " . $conn->error;
        }
    }
}

// 4. Include Header
include '../includes/header.php'; 
?>

<main class="auth-wrapper">
    <div class="auth-card">
        <h2 style="color:white; margin-bottom:10px;">Welcome Back</h2>
        <p style="color:#ccc; margin-bottom:20px;">Login to access your event dashboard</p>

        <?php if (!empty($error_msg)): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>
        
        <form action="" method="POST">     
            
            <div class="role-selector">
                <input type="radio" name="role" id="role_student" value="student" checked>
                <label for="role_student"><i class="fas fa-user-graduate"></i> Student</label>
                
                <input type="radio" name="role" id="role_public" value="public">
                <label for="role_public"><i class="fas fa-users"></i> Public</label>

                <input type="radio" name="role" id="role_staff" value="staff">
                <label for="role_staff"><i class="fas fa-user-shield"></i> Staff</label>
            </div>

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username or Email" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="checkbox-group" style="text-align:left; margin: 15px 0; color: #ccc;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="cursor: pointer;">Remember Me</label>
            </div>

            <button type="submit" class="auth-btn">LOGIN</button>
        </form>

        <div class="auth-links">
            <a href="forgot_password.php">Forgot Password?</a>
            <span class="divider">|</span>
            <span style="color: #ccc;">New here?</span> 
            <a href="register.php" style="color: var(--accent-gold);">Register</a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>