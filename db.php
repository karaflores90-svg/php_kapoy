<?php
$conn = mysqli_connect("localhost", "root", "", "drive");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
