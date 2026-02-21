<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include 'db.php';

$id = $_GET['id'];
$booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$id"));

if(isset($_POST['update'])){
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE bookings SET status='$status' WHERE booking_id=$id");
    header("Location: bookings.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Booking Status | UrbanDrive Admin</title>

<!-- Admin Dashboard CSS -->
<link rel="stylesheet" href="adashboard.css">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    margin: 0;
}

/* Centered Container */
.container {
    max-width: 500px;
    margin: 80px auto;
    background: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Heading */
.container h2 {
    text-align: center;
    color: #2b1d16;
    margin-bottom: 30px;
}

/* Form */
form select {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 25px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

form select:focus {
    border-color: #f59134;
    outline: none;
}

/* Update Button */
button {
    width: 100%;
    padding: 12px;
    background: #f36026;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

button:hover {
    background: #f78c45;
    transform: translateY(-2px);
}

/* Footer */
footer {
    text-align: center;
    padding: 15px;
    background: #ffa053;
    color: white;
    position: fixed;
    bottom: 0;
    width: 100%;
}
</style>
</head>
<body>

<header class="admin-header">
    <div class="logo">Urban<span>Drive</span> Admin</div>
    <nav>
        <a href="reports.php">Dashboard</a>
        <a href="addcar.php">Add Car</a>
        <a href="viewcar.php">View Cars</a>
        <a href="bookings.php" class="active">Bookings</a>
        <a href="customers.php">Customers</a>
        <a href="settings.php">Settings</a>
        <a class="logout" href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Edit Booking Status</h2>
    <form method="post">
        <label for="status">Booking Status:</label>
        <select name="status" id="status" required>
            <option value="Pending" <?= $booking['status']=="Pending"?"selected":"" ?>>Pending</option>
            <option value="Completed" <?= $booking['status']=="Completed"?"selected":"" ?>>Completed</option>
            <option value="Cancelled" <?= $booking['status']=="Cancelled"?"selected":"" ?>>Cancelled</option>
        </select>
        <button type="submit" name="update">Update Status</button>
    </form>
</div>

<footer class="admin-footer">
    © 2026 UrbanDrive
</footer>

</body>
</html>
