<?php
session_start();
require_once "../db.php";

// Only customer can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];

// Fetch bookings of this customer with car info
$bookings = mysqli_query($conn, "
    SELECT b.booking_id, b.booking_date, b.return_date, b.status, b.total_price,
           c.car_name, c.brand, c.price_per_day, c.car_image
    FROM bookings b
    JOIN cars c ON b.car_id = c.car_id
    WHERE b.id = $user_id
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings | UrbanDrive</title>

<!-- Admin Theme -->
<link rel="stylesheet" href="../adashboard.css">

<!-- Custom Styles -->
<style>
.page-content {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}

.page-title {
    text-align: center;
    font-size: 32px;
    color: #2b1d16;
    margin-bottom: 40px;
}

.bookings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.booking-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(255, 106, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.booking-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 35px 70px rgba(255, 106, 0, 0.25);
}

.car-image {
    height: 180px;
    background: #f7f7f7;
}

.car-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.booking-info {
    padding: 20px;
    text-align: center;
}

.booking-info h3 {
    margin: 0 0 8px;
    font-size: 20px;
    color: #2b1d16;
}

.booking-info p {
    font-size: 14px;
    color: #5a3e30;
    margin: 4px 0;
}

.booking-info .price {
    margin: 10px 0;
    font-weight: 700;
    font-size: 18px;
    color: #ff6a00;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    color: #fff;
    font-weight: 600;
    font-size: 13px;
    margin-top: 10px;
}

.status-pending { background: #ff9800; }
.status-approved { background: #2196f3; }
.status-completed { background: #4caf50; }
.status-cancelled { background: #f44336; }

.action-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 18px;
    border-radius: 25px;
    background: #dc3545;
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    transition: opacity 0.3s ease;
}

.action-btn:hover {
    opacity: 0.85;
}

.empty {
    text-align: center;
    font-size: 18px;
    color: #777;
    padding: 60px 0;
}
</style>
</head>
<body>

<header class="admin-header">
    <div class="logo">Urban<span>Drive</span></div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="my_bookings.php" class="active">My Bookings</a>
        <a href="available_cars.php">Available Cars</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<main class="page-content">
    <h1 class="page-title">My Bookings</h1>

    <?php if(mysqli_num_rows($bookings) == 0): ?>
        <div class="empty">You have no bookings yet.</div>
    <?php else: ?>
        <div class="bookings-grid">
            <?php while($b = mysqli_fetch_assoc($bookings)): ?>
                <div class="booking-card">

                    <div class="car-image">
                        <?php if(!empty($b['car_image'])): ?>
                            <img src="../uploads/<?= $b['car_image'] ?>" alt="Car Image">
                        <?php else: ?>
                            <img src="../assets/car-placeholder.png" alt="No Image">
                        <?php endif; ?>
                    </div>

                    <div class="booking-info">
                        <h3><?= htmlspecialchars($b['car_name']) ?></h3>
                        <p><?= htmlspecialchars($b['brand']) ?></p>
                        <p>Booking: <?= $b['booking_date'] ?> → <?= $b['return_date'] ?></p>
                        <div class="price">₱<?= number_format($b['total_price'],2) ?></div>

                        <?php 
                        $status_class = strtolower($b['status']);
                        echo "<div class='status-badge status-$status_class'>{$b['status']}</div>";
                        ?>

                        <?php if($b['status'] == 'Pending'): ?>
                            <a href="cancel_booking.php?id=<?= $b['booking_id'] ?>" 
                               class="action-btn" 
                               onclick="return confirm('Cancel this booking?')">
                               Cancel Booking
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="admin-footer">
    © 2026 UrbanDrive
</footer>

</body>
</html>
