<?php
$conn = mysqli_connect("localhost", "root", "", "tech");

if (!$conn) {
    die("Database connection failed");
}

echo "Success: Database connected";
?>
