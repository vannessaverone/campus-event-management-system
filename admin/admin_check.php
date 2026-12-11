<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ALLOW ACCESS IF: Role is 'staff' OR 'admin'
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    
    // If rejected, redirect to public home
    echo "<script>
            alert('ACCESS DENIED: Staff Access Only.');
            window.location.href = '../index.php'; 
          </script>";
    exit;
}
?>