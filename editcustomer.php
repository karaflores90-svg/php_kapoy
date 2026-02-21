<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}
include 'db.php';

$id = $_GET['id'];
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));

if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id");
    header("Location: customers.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Customer | UrbanDrive Admin</title>
<link rel="stylesheet" href="adashboard.css">
<link rel="stylesheet" href="customers-edit.css"> <!-- new design for form -->
</head>
<body>

<header class="admin-header">
    <div class="logo">Urban<span>Drive</span> Admin</div>
    <nav>
        <a href="reports.php" class="active">Dashboard</a>
        <a href="addcar.php">Add Car</a>
        <a href="viewcar.php">View Cars</a>
        <a href="bookings.php">Bookings</a>
        <a href="customers.php" class="active">Customers</a>
        <a href="settings.php">Settings</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<main class="container">
    <div class="page-header">
        <h2>Edit Profile</h2>
        <a href="customers.php" class="back-link">← Back to Customers</a>
    </div>

    <div class="card form-card">
        <form method="post" class="edit-customer-form">
            
            <div class="form-group">
                <label for="name">Customer Name</label>
                <input type="text" name="name" id="name" value="<?= htmlspecialchars($customer['name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($customer['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($customer['phone']) ?>">
            </div>

            <button type="submit" name="update" class="btn-submit">Update Customer Information</button>
        </form>
    </div>
</main>

<footer class="admin-footer">
    © 2026 UrbanDrive
</footer>

</body>
</html>
