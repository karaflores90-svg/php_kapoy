<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include 'db.php';

// Fetch all bookings with customer and car info
$bookings = mysqli_query($conn, "
    SELECT b.booking_id, b.booking_date, b.status AS booking_status, 
           c.car_name, c.brand, c.car_image, cu.name AS customer_name
    FROM bookings b
    JOIN cars c ON b.car_id = c.car_id
    JOIN users cu ON b.id = cu.id
    ORDER BY b.booking_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings | UrbanDrive Admin</title>

<!-- Dashboard CSS -->
<link rel="stylesheet" href="adashboard.css">

<style>
/* Page Title */
.page-content h1 {
    margin-bottom: 30px;
    color: #2b1d16;
    text-align: center;
}

/* Booking Card Grid */
.booking-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

/* Individual Booking Card */
.booking-card {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* Car Image */
.booking-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* Booking Info */
.booking-info {
    padding: 18px;
    text-align: center;
}

.booking-info h3 {
    margin: 0 0 10px;
    font-size: 20px;
    color: #2b1d16;
}

.booking-info p {
    margin: 5px 0;
    color: #555;
    font-size: 14px;
}

.booking-info .price {
    font-weight: bold;
    color: #ff6a00;
    margin: 10px 0;
}

/* Status */
.booking-info .status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 13px;
}

.status-pending { background: #ffc107; color: #fff; }
.status-completed { background: #28a745; color: #fff; }
.status-cancelled { background: #dc3545; color: #fff; }

/* Actions */
.booking-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 15px;
}

.booking-actions a {
    padding: 6px 15px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 500;
    color: #fff;
    transition: opacity 0.3s;
}

.booking-actions a.edit { background: #007bff; }
.booking-actions a.delete { background: #dc3545; }
.booking-actions a:hover { opacity: 0.85; }

.empty {
    text-align: center;
    padding: 50px;
    color: #777;
    font-size: 18px;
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

<main class="page-content container">
    <h1>All Bookings</h1>

    <?php if(mysqli_num_rows($bookings) == 0): ?>
        <div class="empty">No bookings found.</div>
    <?php else: ?>
        <div class="booking-grid">
            <?php while($booking = mysqli_fetch_assoc($bookings)) { ?>
                <div class="booking-card">
                    <img src="<?= !empty($booking['car_image']) ? '../uploads/'.$booking['car_image'] : '../assets/car-placeholder.png'; ?>" alt="Car Image">
                    <div class="booking-info">
                        <h3><?= $booking['car_name'] ?></h3>
                        <p>Brand: <?= $booking['brand'] ?></p>
                        <p>Customer: <?= $booking['customer_name'] ?></p>
                        <p>Booking Date: <?= $booking['booking_date'] ?></p>
                        <div class="status <?= strtolower($booking['booking_status']) ?>"><?= $booking['booking_status'] ?></div>
                        <div class="booking-actions">
                            <a href="edit_booking.php?id=<?= $booking['booking_id'] ?>" class="edit">Edit</a>
                            <a href="delete_booking.php?id=<?= $booking['booking_id'] ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php endif; ?>
</main>

<footer class="admin-footer">
    © 2026 UrbanDrive
</footer>

</body>
</html>
