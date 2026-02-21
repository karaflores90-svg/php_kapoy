<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include 'db.php';
$customers = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | UrbanDrive</title>
<link rel="stylesheet" href="adashboard.css">
<link rel="stylesheet" href="customers.css">

</head>

<body>

<header class="admin-header">
    <div class="logo">Urban<span>Drive</span> Admin</div>
    <nav>
        <a href="reports.php" class="active">Dashboard</a>
        <a href="addcar.php">Add Cars</a>
        <a href="viewcar.php">View Cars</a>
        <a href="bookings.php">Bookings</a>
        <a href="customers.php" class="active">Customers</a>
        <a href="settings.php">Settings</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>
</header>

<main class="container">

    <div class="page-header">
        <h2>Customers</h2>
        <a href="addcustomer.php" class="btn-primary">+ Add Customer</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($customer = mysqli_fetch_assoc($customers)) { ?>
                <tr>
                    <td><?= $customer['id'] ?></td>
                    <td><?= $customer['name'] ?></td>
                    <td><?= $customer['email'] ?></td>
                    <td><?= $customer['phone'] ?></td>
                    <td><?= date("M d, Y", strtotime($customer['created_at'])) ?></td>
                    <td class="actions">
                        <a href="editcustomer.php?id=<?= $customer['id'] ?>">Edit</a>
                        <a href="deletecustomer.php?id=<?= $customer['id'] ?>" class="delete"
                           onclick="return confirm('Delete this customer?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</main>
<footer class="admin-footer">
    © 2026 UrbanDrive
</footer>
</body>
</html>
