<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maktabad_db"; // magaca database-kaaga saxda ah

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}
echo "✅ Database connected successfully!";
?>
