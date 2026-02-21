<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include 'db.php';
$cars = mysqli_query($conn, "SELECT * FROM cars");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Cars</title>
    
    <title>Admin Dashboard | UrbanDrive</title>
<link rel="stylesheet" href="adashboard.css">
</head>

<body>

<header class="admin-header">
    <div class="logo">Urban<span>Drive</span> Admin</div>
    <nav>
        <a href="reports.php" class="active">Dashboard</a>
        <a href="addcar.php">Add Car</a>
        <a href="viewcar.php">View Cars</a>
        <a href="bookings.php">Bookings</a>
        <a href="customers.php">Customers</a>
        <a href="settings.php">Settings</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>
    <link rel="stylesheet" href="viewcar.css">
</head>
<body>



<div class="page-content">

    <div class="page-header">
        <h1>Car List</h1>
        <a href="addcar.php" class="add-btn">+ Add New Car</a>
    </div>

    <div class="car-grid">
        <?php while ($car = mysqli_fetch_assoc($cars)) { ?>
        <div class="car-card">

            <div class="image-box">
                <?php if (!empty($car['car_image']) && file_exists("uploads/".$car['car_image'])) { ?>
                    <img src="uploads/<?php echo $car['car_image']; ?>">
                <?php } else { ?>
                    <img src="assets/images/no-image.png">
                <?php } ?>
            </div>

            <h3><?php echo $car['car_name']; ?></h3>
            <p class="price">₱<?php echo number_format($car['price_per_day'],2); ?> / day</p>

            <p class="meta">Brand: <?php echo $car['brand']; ?></p>
            <p class="meta">ID: <?php echo $car['car_id']; ?></p>

            <span class="status <?php echo strtolower($car['status']); ?>">
                <?php echo $car['status']; ?>
            </span>

            <div class="actions">
                <a href="edit_car.php?id=<?php echo $car['car_id']; ?>" class="edit">Edit</a>
                <a href="delete_car.php?id=<?php echo $car['car_id']; ?>" class="delete"
                   onclick="return confirm('Delete this car?')">Delete</a>
            </div>

        </div>
        <?php } ?>
    </div>

</div>
</body>
</html>
