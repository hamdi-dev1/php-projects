<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "jamacad"; // EXACT sida MySQL database-ka

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully!";
?>
