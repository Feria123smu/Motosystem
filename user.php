<?php
session_start();
include 'db.php';

// Security: Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['username'];

// Handle New Booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_ride'])) {
    $pickup = mysqli_real_escape_string($conn, $_POST['pickup']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    
    $sql = "INSERT INTO rides (customer_id, pickup_location, destination, status) 
            VALUES ('$user_id', '$pickup', '$destination', 'pending')";
    $conn->query($sql);
    header("Location: user.php"); // Refresh to show new ride
}

// Fetch User's Recent Rides
$rides_query = "SELECT r.*, u.username as rider_name 
                FROM rides r 
                LEFT JOIN users u ON r.rider_id = u.id 
                WHERE r.customer_id = '$user_id' 
                ORDER BY r.ride_date DESC";
$rides_result = $conn->query($rides_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoRide - Customer</title>
    <style>
        :root {
            --primary-blue: #1e62ff;
            --bg-gray: #f8f9fa;
            --text-main: #333;
            --border-color: #e0e0e0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: white;
            margin: 0;
            color: var(--text-main);
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            border-bottom: 1px solid var(--border-color);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: bold;
            color: #000;
        }
        .logo-icon {
            background: var(--primary-blue);
            color: white;
            padding: 8px;
            border-radius: 8px;
            font-size: 18px;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: right;
        }
        .user-profile span { font-size: 14px; font-weight: bold; }
        .user-profile small { color: gray; display: block; text-transform: uppercase; font-size: 11px; }

        /* Main Layout */
        .main-container {
            display: flex;
            padding: 50px;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Booking Card (Left) */
        .booking-card {
            width: 350px;
            padding: 30px;
            border: 1px solid var(--border-color);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .booking-card h2 { margin-top: 0; font-size: 24px; margin-bottom: 25px; }
        .input-group { margin-bottom: 20px; position: relative; }
        .input-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; }
        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
        }
        .input-group input:focus { border-color: var(--primary-blue); outline: none; }
        .input-group .icon { position: absolute; left: 15px; top: 38px; color: #aaa; }

        .btn-book {
            width: 100%;
            padding: 15px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-book:hover { background: #004edb; }

        /* Rides Section (Right) */
        .rides-section { flex: 1; }
        .rides-section h3 { font-size: 22px; margin-bottom: 20px; }

        .ride-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px;
            border: 1px solid var(--border-color);
            border-radius: 15px;
            margin-bottom: 15px;
        }
        .ride-info { display: flex; align-items: center; gap: 20px; }
        .check-icon {
            color: #28a745;
            background: #e8f5e9;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 20px;
        }
        .route-text { font-size: 18px; font-weight: 500; }
        .ride-meta { color: #888; font-size: 13px; margin-top: 5px; }

        .status-badge {
            background: #e1f5fe;
            color: #0288d1;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-completed { background: #e8f5e9; color: #2e7d32; }

        footer {
            text-align: center;
            color: #aaa;
            font-size: 14px;
            margin-top: 50px;
            padding-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">
        <div class="logo-icon">M</div> MotoRide
    </div>
    <div class="user-profile">
        <div>
            <span><?php echo $user_name; ?></span>
            <small>Customer</small>
        </div>
        <a href="logout.php" style="text-decoration: none; font-size: 20px; color: #333;">⏻</a>
    </div>
</div>

<div class="main-container">
    <div class="booking-card">
        <h2>Book a Ride</h2>
        <form method="POST">
            <div class="input-group">
                <label>Pickup Location</label>
                <span class="icon">📍</span>
                <input type="text" name="pickup" placeholder="Enter pickup point" required>
            </div>
            <div class="input-group">
                <label>Destination</label>
                <span class="icon">✈</span>
                <input type="text" name="destination" placeholder="Where to?" required>
            </div>
            <button type="submit" name="book_ride" class="btn-book">Book Ride Now</button>
        </form>
    </div>

    <div class="rides-section">
        <h3>Your Recent Rides</h3>
        
        <?php if ($rides_result->num_rows > 0): ?>
            <?php while($row = $rides_result->fetch_assoc()): ?>
                <div class="ride-item">
                    <div class="ride-info">
                        <div class="check-icon">✓</div>
                        <div>
                            <div class="route-text">
                                <?php echo htmlspecialchars(strtolower($row['pickup_location'])); ?> 
                                → 
                                <?php echo htmlspecialchars(strtolower($row['destination'])); ?>
                            </div>
                            <div class="ride-meta">
                                <?php echo date('n/j/Y, g:i:s A', strtotime($row['ride_date'])); ?> 
                                • Rider: <?php echo $row['rider_name'] ?? '<i>searching...</i>'; ?>
                            </div>
                        </div>
                    </div>
                    <div class="status-badge <?php echo ($row['status'] == 'completed') ? 'status-completed' : ''; ?>">
                        <?php echo strtoupper($row['status']); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: #888;">No rides found.</p>
        <?php endif; ?>
    </div>
</div>

<footer>
    © 2026 MotoRide Platform. All rights reserved.
</footer>

</body>
</html>