<?php
// 1. Fix Paths (Go up one level)
require_once '../config.php';
include '../includes/header.php';

// 2. Get Token
$token = $_GET["token"] ?? "";

// If no token, kick them out
if (!$token) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$token_hash = hash("sha256", $token);

// 3. Verify Token Logic
// Note: We use table 'user' (singular) to match your other files
$sql = "SELECT * FROM user WHERE reset_token_hash = ? AND reset_token_expires_at > NOW()";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$message = "";
$msg_type = "";
$show_form = true;

// Check if token is invalid
if ($user === null) {
    $message = "Link is invalid or has expired.";
    $msg_type = "error";
    $show_form = false;
}

// 4. Handle Form Submission (Self-Processing)
if ($_SERVER["REQUEST_METHOD"] == "POST" && $show_form) {
    
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
        $msg_type = "error";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $msg_type = "error";
    } else {
        // Hash and Update
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $update_sql = "UPDATE user SET password = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $password_hash, $user["id"]);

        if ($update_stmt->execute()) {
            $message = "Password updated! <a href='login.php' style='color:var(--accent-gold); font-weight:bold; text-decoration:underline;'>Login Now</a>";
            $msg_type = "success";
            $show_form = false; // Hide inputs on success
        } else {
            $message = "Database error.";
            $msg_type = "error";
        }
    }
}
?>

<main class="auth-wrapper">
    <div class="auth-card">
        
        <h2>New Password</h2>
        <p style="color:#ccc; margin-bottom:20px;">Create a new secure password.</p>

        <?php if (!empty($message)): ?>
            <div class="<?php echo ($msg_type == 'success') ? 'alert-success' : 'alert-error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($show_form): ?>
            <form action="" method="POST">
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="New Password" required minlength="6">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Confirm New Password" required minlength="6">
                </div>
                
                <button type="submit" class="auth-btn">Update Password</button>
            </form>
        <?php endif; ?>

        <div class="auth-links">
            <a href="login.php">Back to Login</a>
        </div>

    </div>
</main>

<?php include '../includes/footer.php'; ?>