<?php
session_start();
require_once "../db.php";

// Only customer can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| GET AVAILABLE CARS
|--------------------------------------------------------------------------
| Exclude cars that currently have Approved bookings
*/
$cars = mysqli_query($conn, "
    SELECT * FROM cars c
    WHERE c.car_id NOT IN (
        SELECT b.car_id 
        FROM bookings b 
        WHERE b.status = 'Approved'
    )
    ORDER BY c.car_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer Dashboard | UrbanDrive</title>

    <title>Available Cars</title>

    <!-- Dashboard Design -->
    <link rel="stylesheet" href="../adashboard.css">

    <!-- Available Cars Custom Design -->
    <link rel="stylesheet" href="available_cars.css">
</head>
<body>

<!-- Header -->
<header class="admin-header">
    <div class="logo">Urban<span>Drive</span></div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="available_cars.php" class="active">Available Cars</a>
        <a href="profile.php">Profile</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<!-- Main Content -->
<main class="page-content container">

    <h1 class="page-title">Available Cars</h1>

    <?php if(mysqli_num_rows($cars) == 0): ?>
        <div class="empty">
            No cars available at the moment.
        </div>
    <?php else: ?>
        <div class="car-grid">

            <?php while($car = mysqli_fetch_assoc($cars)) { ?>
                <div class="car-card">

                    <div class="car-image">
                        <?php if(!empty($car['car_image'])): ?>
                            <img src="../uploads/<?php echo $car['car_image']; ?>" alt="Car Image">
                        <?php else: ?>
                            <img src="../assets/car-placeholder.png" alt="No Image">
                        <?php endif; ?>
                    </div>

                    <div class="car-info">
                        <h3><?php echo $car['car_name']; ?></h3>
                        <p><?php echo $car['brand']; ?></p>

                        <div class="car-price">
                            ₱<?php echo number_format($car['price_per_day'],2); ?> / day
                        </div>

                        <a class="rent-btn"
                           href="rent_process.php?id=<?php echo $car['car_id']; ?>"
                           onclick="return confirm('Rent this car?');">
                            Rent Now
                        </a>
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
