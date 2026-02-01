<?php
$host = "localhost";   // XAMPP default
$user = "root";        // default MySQL user
$pass = "";            // default no password
$db   = "my_project";  // exact database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully to database:".$db;
?>