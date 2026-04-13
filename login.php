<?php
session_start();
include 'db.php'; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') { header("Location: admin_dashboard.php"); }
            elseif ($user['role'] == 'rider') { header("Location: rider_portal.php"); }
            else { header("Location: user.php"); }
            exit();
        } else { $error = "Incorrect password."; }
    } else { $error = "User not found."; }
}
?>












<!DOCTYPE html>
<html>
<head>
    <title>MotoRide Login</title>
    <style>
        :root {
            --primary: #1e62ff;
            --rider-orange: #f6ad55;
            --bg: #f0f2f5;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background: var(--bg); 
            margin: 0;
        }
        .card { 
            background: white; 
            padding: 2.5rem; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
            width: 320px; 
            text-align: center;
        }
        h2 { margin: 0; color: var(--primary); font-weight: 800; }
        h3 { margin-bottom: 1.5rem; color: #333; font-weight: 500; }
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 8px 0; 
            box-sizing: border-box; 
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold;
            margin-top: 10px;
            transition: 0.2s;
        }
        button:hover { background: #1557b0; }
        .error { color: #dc3545; font-size: 13px; margin-bottom: 10px; }
        
        .register-container {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 13px;
            color: #666;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-outline {
            display: block;
            padding: 10px;
            text-decoration: none;
            font-weight: 600;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-user {
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        .btn-user:hover { background: #f0f5ff; }

        .btn-rider {
            color: #c2410c;
            border: 1px solid var(--rider-orange);
            background: #fffaf0;
        }
        .btn-rider:hover { background: #ffedd5; }
    </style>
</head>
<body>
    <div class="card">
        <h2>MotoRide</h2>
        <h3>Login</h3>
        
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <div class="register-container">
            <span>New to MotoRide?</span>
            <a href="signup.php" class="btn-outline btn-user">Create Customer Account</a>
            <a href="signup_rider.php" class="btn-outline btn-rider">Become a Rider</a>
        </div>
    </div>
</body>
</html>