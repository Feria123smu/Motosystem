<?php
session_start();
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch current user data
$query = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $query->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $update_sql = "UPDATE users SET fullname='$fullname', username='$username', role='$role', status='$status' WHERE id=$user_id";
    
    if ($conn->query($update_sql)) {
        // Log action
        $admin_id = $_SESSION['user_id'];
        $conn->query("INSERT INTO audit_logs (user_id, action) VALUES ($admin_id, 'Updated User ID: $user_id')");
        
        header("Location: admin_dashboard.php?msg=updated");
        exit();
    } else {
        $message = "Error updating user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User | MotoRide</title>
    <style>
        :root { --primary-blue: #1e62ff; --border: #eaecf4; --bg: #f8f9fc; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 12px; border: 1px solid var(--border); width: 100%; max-width: 400px; }
        h2 { margin-top: 0; font-size: 18px; color: #333; }
        label { display: block; font-size: 12px; font-weight: bold; color: #666; margin-bottom: 5px; margin-top: 15px; }
        input, select { width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 6px; box-sizing: border-box; }
        .btn-save { background: var(--primary-blue); color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 20px; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; font-size: 13px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit User Details</h2>
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

        <label>Username</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label>Role</label>
        <select name="role">
            <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
            <option value="rider" <?php if($user['role'] == 'rider') echo 'selected'; ?>>Rider</option>
            <option value="customer" <?php if($user['role'] == 'customer') echo 'selected'; ?>>Customer</option>
        </select>

        <label>Account Status</label>
        <select name="status">
            <option value="active" <?php if($user['status'] == 'active') echo 'selected'; ?>>Active</option>
            <option value="pending" <?php if($user['status'] == 'pending') echo 'selected'; ?>>Pending</option>
            <option value="inactive" <?php if($user['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
        </select>

        <button type="submit" class="btn-save">Save Changes</button>
        <a href="admin_dashboard.php" class="btn-cancel">Cancel</a>
    </form>
</div>

</body>
</html>
