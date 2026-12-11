<?php 
// 1. INCLUDE CONFIG (Go up one level)
require_once '../config.php'; 

// 2. INCLUDE HEADER (Go up one level, then into includes)
include '../includes/header.php'; 
?>

<main class="auth-wrapper">
    <div class="auth-card">
        <h2>Reset Password</h2>
        <p>Please enter your email address to request a password reset.</p>

        <form action="send_reset_link.php" method="POST">     
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required>
            </div>

            <button type="submit" class="auth-btn">
                SEND LINK <i class="fas fa-paper-plane"></i>
            </button>
        </form>

        <div class="auth-links">
            <a href="login.php">
                <i class="fas fa-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>
</main>

<?php 
// 3. INCLUDE FOOTER
include '../includes/footer.php'; 
?>