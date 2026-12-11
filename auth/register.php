<?php 
// 1. Start Session & Load Config
session_start();
require_once '../config.php'; 

// 2. Initialize Variables
$message = "";
$msg_type = ""; // 'error' or 'success'

// 3. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize inputs
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    // Only student and public accounts can sign up here.
    // Staff and admin roles are given by an admin from the admin panel (Users > Edit),
    // so a visitor cannot make themselves staff by editing the form.
    $allowed_roles = ['student', 'public'];
    $role = isset($_POST['role']) && in_array($_POST['role'], $allowed_roles, true)
        ? $_POST['role']
        : 'public';
    
    // Check if terms are agreed to
    if (!isset($_POST['terms'])) {
        $message = "You must agree to the Terms & Conditions.";
        $msg_type = "error";
    } 
    // Basic Field Validation
    elseif (empty($fullname) || empty($username) || empty($email) || empty($password)) {
        $message = "All fields are required.";
        $msg_type = "error";
    } 
    else {
        // 4. Check for Duplicates
        // Note: Using table 'user' (singular)
        $checkStmt = $conn->prepare("SELECT id FROM user WHERE username = ? OR email = ?");
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $message = "Username or Email already exists. Please try another.";
            $msg_type = "error";
        } else {
            // 5. Create New User
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = $conn->prepare("INSERT INTO user (fullname, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
            
            if ($insertStmt) {
                $insertStmt->bind_param("sssss", $fullname, $username, $email, $hashed_password, $role);

                if ($insertStmt->execute()) {
                    // Success Message with Link to Login
                    $message = "Registration successful! <a href='login.php' style='color: inherit; text-decoration: underline; font-weight:bold;'>Login here</a>.";
                    $msg_type = "success";
                } else {
                    $message = "System error: " . $conn->error;
                    $msg_type = "error";
                }
                $insertStmt->close();
            } else {
                 $message = "Database preparation error: " . $conn->error;
                 $msg_type = "error";
            }
        }
        $checkStmt->close();
    }
}

// Include Header
include '../includes/header.php'; 
?>

<main class="auth-wrapper">
    <div class="auth-card">
        <h2>Create Account</h2>
        <p>Join CEMS today to participate in events!</p>

        <?php if (!empty($message)): ?>
            <div class="<?php echo ($msg_type == 'success') ? 'alert-success' : 'alert-error'; ?>">
                <?php if($msg_type == 'success'): ?>
                    <i class="fas fa-check-circle"></i>
                <?php else: ?>
                    <i class="fas fa-exclamation-circle"></i>
                <?php endif; ?>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">     
            
            <div class="role-selector">
                <input type="radio" name="role" id="role_student" value="student" checked>
                <label for="role_student"><i class="fas fa-user-graduate"></i> Student</label>
                
                <input type="radio" name="role" id="role_public" value="public">
                <label for="role_public"><i class="fas fa-users"></i> Public</label>

            </div>

            <div class="input-group">
                <i class="fas fa-user-circle"></i>
                <input type="text" name="fullname" placeholder="Full Name" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>" required>
            </div>

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms" style="cursor: pointer; font-size: 0.9rem;">
                    I agree to the <a href="#" style="color: var(--accent-gold);">Terms & Conditions</a>
                </label>
            </div>

            <button type="submit" class="auth-btn">REGISTER</button>
        </form>

        <div class="auth-links">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
