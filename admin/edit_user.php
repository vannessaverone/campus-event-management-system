<?php
include 'header.php';
require_once '../config.php';

// 1. GET USER ID
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit;
}
$id = intval($_GET['id']);

// 2. FETCH USER DATA (Fixed Table Name: 'user')
$stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('User not found!'); window.location='users.php';</script>";
    exit;
}

// 3. HANDLE UPDATE FORM SUBMISSION
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    // Optional: Update Password only if filled
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        // Fixed Table Name: 'user'
        $update_sql = "UPDATE user SET fullname=?, username=?, email=?, role=?, password=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssssi", $fullname, $username, $email, $role, $password, $id);
    } else {
        // Fixed Table Name: 'user'
        $update_sql = "UPDATE user SET fullname=?, username=?, email=?, role=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ssssi", $fullname, $username, $email, $role, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully!'); window.location='users.php';</script>";
    } else {
        $error = "Error updating user.";
    }
}
?>

<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-group { margin-bottom: 20px; }
    
    label {
        display: block;
        color: #D4AF37; /* Gold */
        margin-bottom: 8px;
        font-weight: bold;
    }

    input, select {
        width: 100%;
        padding: 12px;
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        color: white;
        font-size: 1rem;
        box-sizing: border-box;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #D4AF37;
    }
    
    /* Ensure dropdown options are readable on dark backgrounds */
    option {
        background-color: #333;
        color: white;
    }

    .btn-submit {
        background: #D4AF37;
        color: #002366;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        width: 100%;
        font-size: 1rem;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: white;
        color: #002366;
    }

    .btn-cancel {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #ccc;
        text-decoration: none;
    }
    .btn-cancel:hover { color: white; }
</style>

<div class="page-header">
    <h1 class="page-title">Edit User</h1>
</div>

<div class="form-container">
    <form method="POST" action="">
        
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="student" <?php if($user['role'] == 'student') echo 'selected'; ?>>Student</option>
                <option value="staff" <?php if($user['role'] == 'staff') echo 'selected'; ?>>Staff</option>
                <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                <option value="public" <?php if($user['role'] == 'public') echo 'selected'; ?>>Public</option>
            </select>
        </div>

        <div class="form-group">
            <label>New Password (Optional)</label>
            <input type="password" name="password" placeholder="Leave blank to keep current password">
        </div>

        <button type="submit" class="btn-submit">Update User</button>
        <a href="users.php" class="btn-cancel">Cancel</a>

    </form>
</div>

</body>
</html>