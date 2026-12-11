<?php
// 1. Include Config & Header
require_once '../config.php';
include '../includes/header.php';
?>

<main class="auth-wrapper">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $email = $_POST["email"];

        // 1. Generate Secure Token
        $token = bin2hex(random_bytes(16));
        $token_hash = hash("sha256", $token);
        
        // Token expires in 30 minutes
        $expiry = date("Y-m-d H:i:s", time() + 60 * 30);

        // 2. Update Database (Using table 'user')
        $sql = "UPDATE user SET reset_token_hash = ?, reset_token_expires_at = ? WHERE email = ?";
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
             die("SQL Error: " . $conn->error);
        }
        
        $stmt->bind_param("sss", $token_hash, $expiry, $email);
        $stmt->execute();

        if ($stmt->affected_rows) {
            
            // 3. Generate Link
            $reset_link = "reset_password.php?token=" . $token;
            
            ?>
            <div class="auth-card">
                <div class="success-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                
                <h2 style="color: var(--text-gold); margin-bottom: 10px;">Check Your Inbox</h2>
                
                <p style="margin-bottom: 20px;">
                    We have generated a password reset link for: <br>
                    <strong style="color: #fff;"><?php echo htmlspecialchars($email); ?></strong>
                </p>
                
                <div class="notice-box">
                    <i class="fas fa-info-circle" style="color: var(--accent-gold);"></i> 
                    <strong>Simulation Mode:</strong><br>
                    Since this is a local server (Localhost), we cannot send real emails. 
                    <br><br>
                    Click the button below to simulate clicking the link in your email:
                </div>

                <a href="<?php echo $reset_link; ?>auth/login.php" class="auth-btn">
                    Reset Password Now
                </a>
                
                <div class="auth-links">
                    <a href="login.php">Back to Login</a>
                </div>

            </div>
            <?php

        } else {
            // Email not found logic
            echo "<script>
                    alert('Email address not found in our records.'); 
                    window.location.href='forgot_password.php';
                  </script>";
        }
    } else {
        // Direct Access Prevention
        header("Location: forgot_password.php");
        exit;
    }
    ?>
</main>

<?php include '../includes/footer.php'; ?>