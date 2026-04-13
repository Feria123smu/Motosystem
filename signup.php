<?php
session_start();
include 'db.php'; 

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim(mysqli_real_escape_string($conn, $_POST['fullname']));
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password = $_POST['password']; 
    $role = 'customer';

   
    $password_regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/";

    if (empty($fullname) || empty($username) || empty($password)) {
        $message = "All fields are required.";
        $message_type = "error";
    } 
    elseif (strlen($username) < 4) {
        $message = "Username must be at least 4 characters long.";
        $message_type = "error";
    }
    elseif (!preg_match($password_regex, $password)) {
        $message = "Password must be at least 8 characters and include uppercase, lowercase, and a number.";
        $message_type = "error";
    }
    else {
     
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $message = "Username already taken.";
            $message_type = "error";
        } else {
            $sql = "INSERT INTO users (fullname, username, password, role) 
                    VALUES ('$fullname', '$username', '$password', '$role')";
            
            if ($conn->query($sql)) {
                $message = "Account created! You can now login.";
                $message_type = "success";
            } else {
                $message = "Registration failed.";
                $message_type = "error";
            }
        }
    }
}
?>

















<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MotoRide - Secure Signup</title>
    <style>
        :root { --primary: #1e62ff; --bg: #f8f9fc; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 380px; }
        .logo { font-size: 24px; font-weight: 800; color: var(--primary); text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        
        /* Password hint style */
        .hint { font-size: 11px; color: #888; text-align: left; margin-top: -5px; margin-bottom: 10px; padding: 0 5px; }
        
        button { width: 100%; padding: 13px; background: var(--primary); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 10px; }
        .message { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; text-align: center; }
        .error { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .success { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
        .footer { text-align: center; margin-top: 20px; font-size: 14px; }
        a { color: var(--primary); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="card">
    <div class="logo">MotoRide</div>
    <h2 style="text-align: center; font-size: 18px; color: #333;">Create Secure Account</h2>

    <?php if($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        
        <input type="password" name="password" placeholder="Password" required>
        <div class="hint">Use 8+ characters with uppercase, lowercase & numbers.</div>
        
        <button type="submit">Sign Up</button>
    </form>

    <div class="footer">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>