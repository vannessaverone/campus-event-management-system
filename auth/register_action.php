<?php 
    include 'header.php'; 
    include 'topNav.php'; 
?>

<main style="margin-top: 60px; padding: 0;">
    <div class="auth-wrapper">
        <div class="auth-card" style="text-align: left; max-width: 600px;">
            
            <h2 style="text-align: center; color: var(--text-gold);">Registration Status</h2>
            <p style="text-align: center;">Processing your application...</p>
            
            <div style="background: rgba(0,0,0,0.3); padding: 25px; border-radius: 10px; color: white; border: 1px solid rgba(255,255,255,0.1);">
                
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    
                    echo "<h3 style='color: #4ade80; text-align: center; margin-bottom: 20px;'>✅ Success! Data Received</h3>";

                    $category = isset($_POST['category']) ? $_POST['category'] : 'Not Selected';
                    $name     = $_POST['name'];
                    $email    = $_POST['email'];
                    $phone    = $_POST['phone'];
                    $password = $_POST['password'];

                    echo "<p style='margin-bottom: 10px;'><strong>Category:</strong> <span style='color: #ddd;'>$category</span></p>";
                    echo "<p style='margin-bottom: 10px;'><strong>Name:</strong> <span style='color: #ddd;'>$name</span></p>";
                    echo "<p style='margin-bottom: 10px;'><strong>Email:</strong> <span style='color: #ddd;'>$email</span></p>";
                    echo "<p style='margin-bottom: 10px;'><strong>Phone:</strong> <span style='color: #ddd;'>$phone</span></p>";
                    echo "<p style='margin-bottom: 10px;'><strong>Password:</strong> <span style='color: #ddd;'>$password</span></p>";

                    echo "<hr style='border: 0; border-top: 1px solid rgba(255,255,255,0.2); margin: 15px 0;'>";
                    
                    if(isset($_POST['event'])){
                        $events = $_POST['event']; 
                        
                        echo "<p><strong>Selected Interests:</strong></p>";
                        echo "<ul style='margin-top: 5px; margin-left: 20px; color: var(--text-gold);'>";
                        
                        foreach($events as $interest){
                            echo "<li>$interest</li>";
                        }
                        echo "</ul>";
                        
                    } else {
                        echo "<p><strong>Interests:</strong> <span style='color: #ff6b6b;'>None selected</span></p>";
                    }

                } else {
                    echo "<p style='color: #ff6b6b; text-align: center;'>❌ Error: No form data was submitted.</p>";
                }
                ?>

            </div>

            <br>
            <div style="text-align: center;">
                <a href="login.php" class="auth-btn" style="text-decoration: none; display: inline-block; width: auto; padding: 10px 40px;">
                    Go to Login
                </a>
            </div>

        </div>
    </div>
</main>

<?php 
    include 'footer.php'; 
?>