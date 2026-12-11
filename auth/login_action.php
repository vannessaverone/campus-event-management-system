<?php 
    include 'header.php'; 
    include 'topNav.php'; 
?>

<main style="margin-top: 60px; padding: 0;">
    <div class="auth-wrapper">
        <div class="auth-card">
            
            <h2 style="color: var(--text-gold);">Login Verification</h2>
            
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                
                $email = $_POST['login_email'];
                $password = $_POST['login_password'];

                echo "<div style='margin: 20px 0;'>";
                echo "<i class='fas fa-check-circle' style='font-size: 3rem; color: #4ade80;'></i>";
                echo "<p style='margin-top: 10px; font-weight: bold;'>Form submitted successfully via POST</p>";
                echo "</div>";

                echo "<div style='background: rgba(255,255,255,0.15); padding: 20px; border-radius: 10px; text-align: left; border: 1px solid var(--accent-gold);'>";
                echo "<p style='margin-bottom: 8px;'><strong>Email Received:</strong> <br><span style='color: #ddd;'>$email</span></p>";
                echo "<p><strong>Password Received:</strong> <br><span style='color: #ddd;'>$password</span></p>";
                echo "</div>";

            } else {
                echo "<div style='margin: 20px 0;'>";
                echo "<i class='fas fa-times-circle' style='font-size: 3rem; color: #ff6b6b;'></i>";
                echo "<p style='margin-top: 10px; color: #ff6b6b;'>Access Denied. Please submit the form properly.</p>";
                echo "</div>";
            }
            ?>

            <br>
            <div style="text-align: center;">
                <a href="index.php" class="auth-btn" style="text-decoration: none; display: inline-block; width: 100%;">
                    Continue to Dashboard
                </a>
            </div>

        </div>
    </div>
</main>

<?php 
    include 'footer.php'; 
?>