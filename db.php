<?php
$conn = mysqli_connect("localhost", "root", "", "bim_lab", 3307);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
