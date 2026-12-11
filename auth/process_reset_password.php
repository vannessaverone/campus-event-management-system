<?php
// 1. Fix Path to Config (Go up one level)
require_once '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $token = $_POST["token"];
    $token_hash = hash("sha256", $token);
    
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {
        // Javascript alert for better user experience instead of die()
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit;
    }

    // 2. Verify Token Again
    // CHANGED: Table name from 'users' to 'user'
    // CHANGED: Using 'user_id' if that is your column name (or 'id' if you kept it simple)
    $sql = "SELECT * FROM user WHERE reset_token_hash = ? AND reset_token_expires_at > NOW()";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $token_hash);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // 3. Hash New Password NOT RECOMMENDED IF YOU ARE STORING PLAIN TEXT
        // In your profile.php, you were storing plain text passwords. 
        // IF you want to switch to secure hashing, use this line:
        // $password_final = password_hash($password, PASSWORD_DEFAULT);
        
        // IF you are still using plain text (as seen in your profile.php):
        $password_final = $password; 

        // 4. Update Password & Clear Token
        // CHANGED: Table name 'users' -> 'user'
        // CHANGED: WHERE id = ? -> WHERE user_id = ? (Check your DB column name!)
        // I will assume 'user_id' based on your previous profile.php code.
        $sql = "UPDATE user SET password = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE user_id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $password_final, $user["user_id"]);
        
        if ($stmt->execute()) {
            echo "<script>
                    alert('Password updated successfully! You can now login.'); 
                    window.location.href='login.php';
                  </script>";
        } else {
            echo "<script>alert('Error updating password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Token invalid or expired.'); window.location.href='forgot_password.php';</script>";
    }
}
?>