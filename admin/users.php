<?php 
include 'header.php'; 
// Ensure admin_check.php exists
if (file_exists('admin_check.php')) {
    require_once 'admin_check.php';
}
require_once '../config.php';

// 2. HANDLE ACTIONS (Delete User)
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // Prevent deleting yourself
    if (isset($_SESSION['user_id']) && $id == $_SESSION['user_id']) {
        echo "<script>alert('You cannot delete your own account!'); window.location='users.php';</script>";
    } else {
        $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>alert('User deleted successfully.'); window.location='users.php';</script>";
        } else {
            echo "<script>alert('Error deleting user: " . $conn->error . "');</script>";
        }
    }
}

// 3. FETCH DATA

// Staff (Previously labeled as Admins)
$sql_staff = "SELECT * FROM user WHERE role = 'staff' ORDER BY id DESC";
$res_staff = $conn->query($sql_staff);

// Students
$sql_students = "SELECT * FROM user WHERE role = 'student' ORDER BY id DESC";
$res_students = $conn->query($sql_students);

// Public Users
$sql_public = "SELECT * FROM user WHERE role = 'public' ORDER BY id DESC";
$res_public = $conn->query($sql_public);
?>

<style>
    /* Match the "Glass" look */
    .table-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 40px;
        overflow-x: auto;
    }

    /* UPDATED: Flex header for title + button */
    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-title {
        color: #D4AF37;
        margin-bottom: 0; /* Removed margin here, handled by header-flex */
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.5rem;
    }

    /* UPDATED: Add Button Style */
    .btn-add {
        background: #D4AF37; /* Gold */
        color: #002366;      /* Dark Blue */
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s;
    }
    .btn-add:hover {
        background: white;
        color: #002366;
    }

    table { width: 100%; border-collapse: collapse; color: white; }
    th {
        text-align: left; padding: 15px; color: #D4AF37;
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;
    }
    td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover { background: rgba(255, 255, 255, 0.05); }

    /* Badges */
    .role-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; display: inline-block; }
    
    /* UPDATED: Renamed badge-admin to badge-staff */
    .badge-staff { background: #D4AF37; color: #002366; }
    
    .badge-student { background: rgba(13, 110, 253, 0.2); color: #6ea8fe; border: 1px solid rgba(13, 110, 253, 0.3); }
    .badge-public { background: rgba(25, 135, 84, 0.2); color: #75b798; border: 1px solid rgba(25, 135, 84, 0.3); }

    /* Buttons */
    .action-buttons { display: flex; gap: 10px; align-items: center; }
    .btn-action {
        width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;
        border-radius: 8px; text-decoration: none; transition: 0.3s; font-size: 1rem;
    }
    .btn-delete { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }
    .btn-delete:hover { background: #ef4444; color: white; }
    
    .user-meta strong { display: block; }
    .user-meta small { color: #ccc; font-size: 0.8rem; }
    .you-badge { color: #D4AF37; font-size: 0.85rem; font-style: italic; opacity: 0.8; }
</style>

<div class="page-header">
    <h1 class="page-title">Manage Users</h1>
</div>

<div class="table-card">
    <div class="header-flex">
        <h2 class="section-title"><i class="fas fa-id-badge"></i> Staff Members</h2>
    </div>

    <table>
        <thead>
            <tr><th>ID</th><th>User Profile</th><th>Email</th><th>Role</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php if ($res_staff && $res_staff->num_rows > 0): ?>
                <?php while($row = $res_staff->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="user-meta">
                                <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><span class="role-badge badge-staff">Staff</span></td>
                        <td>
                            <div class="action-buttons">
                                <?php if (isset($_SESSION['user_id']) && $row['id'] != $_SESSION['user_id']): ?>
                                    <a href="users.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this Staff member?');" title="Delete User"><i class="fas fa-trash"></i></a>
                                <?php else: ?>
                                    <span class="you-badge">(You)</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center; color: #ccc;">No staff members found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="table-card">
    <h2 class="section-title" style="margin-bottom: 20px;"><i class="fas fa-user-graduate"></i> Students</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>User Profile</th><th>Email</th><th>Role</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php if ($res_students && $res_students->num_rows > 0): ?>
                <?php while($row = $res_students->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="user-meta">
                                <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><span class="role-badge badge-student">Student</span></td>
                        <td>
                            <div class="action-buttons">
                                <a href="users.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this Student?');" title="Delete User"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center; color: #ccc;">No students found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="table-card">
    <h2 class="section-title" style="margin-bottom: 20px;"><i class="fas fa-users"></i> Public Users</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>User Profile</th><th>Email</th><th>Role</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php if ($res_public && $res_public->num_rows > 0): ?>
                <?php while($row = $res_public->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="user-meta">
                                <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><span class="role-badge badge-public">Public</span></td>
                        <td>
                            <div class="action-buttons">
                                <a href="users.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this User?');" title="Delete User"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center; color: #ccc;">No public users found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>